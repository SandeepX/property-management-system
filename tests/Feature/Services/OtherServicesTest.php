<?php

use App\Models\BlogReview;
use App\Models\ContactMessage;
use App\Enums\PublishStatus;
use App\Models\Faq;
use App\Jobs\SendNewsLetterMail;
use App\Models\NewsLetter;
use App\Notifications\ContactMessageNotificaiton;
use App\Models\Property;
use App\Services\BlogService;
use App\Services\ContactMessageService;
use App\Services\NewsletterService;
use App\Services\PropertyTaxonomyService as TaxonomyService;
use App\Services\SiteContentService;
use App\Services\SubscriberService;
use App\Models\Subscriber;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;

beforeEach(function () {
    $this->seedRoles();
    Mail::fake();
    Notification::fake();
});

test('contact message is stored and admins are notified', function () {
    $admin = $this->makeUser([], 'Super Admin');
    $service = $this->app->make(ContactMessageService::class);

    $message = $service->store([
        'name' => 'Visitor Name',
        'email' => 'visitor@example.test',
        'subject' => 'Property inquiry',
        'phone' => '9800000000',
        'message' => 'Interested in this property',
    ]);

    $this->assertInstanceOf(ContactMessage::class, $message);
    $this->assertDatabaseHas('contact_messages', [
        'id' => $message->id,
        'email' => 'visitor@example.test',
    ]);
    Notification::assertSentTo($admin, ContactMessageNotificaiton::class);
});

test('subscriber lifecycle', function () {
    $service = $this->app->make(SubscriberService::class);

    $this->assertSame('subscribed', $service->subscribe('reader@example.test'));
    $subscriber = Subscriber::where('email', 'reader@example.test')->firstOrFail();
    $this->assertFalse((bool) $subscriber->status);
    $this->assertNotNull($subscriber->token);

    // An inactive previous subscriber is replaced with a fresh record.
    $oldToken = $subscriber->token;
    $this->assertSame('subscribed', $service->subscribe('reader@example.test'));
    $subscriber = Subscriber::where('email', 'reader@example.test')->firstOrFail();
    $this->assertNotSame($oldToken, $subscriber->token);
    $this->assertSame(1, Subscriber::where('email', 'reader@example.test')->count());

    $confirmed = $service->confirm($subscriber->token);
    $this->assertSame($subscriber->id, $confirmed->id);
    $this->assertTrue((bool) $confirmed->status);
    $this->assertNull($confirmed->token);

    $this->assertSame('already', $service->subscribe('reader@example.test'));
    $this->assertTrue($service->unsubscribe('reader@example.test'));
    $this->assertFalse($service->unsubscribe('reader@example.test'));
    $this->assertDatabaseMissing('subscribers', ['email' => 'reader@example.test']);
});

test('blog categories tags posts reviews and deletion', function () {
    $service = $this->app->make(BlogService::class);
    $user = $this->makeUser([], 'User');

    $category = $service->storeCategory([
        'title' => 'Tech News',
        'description' => 'Technology updates',
    ], true);

    $this->assertSame('Tech News', $category->title);
    $this->assertSame('tech-news', $category->slug);
    $this->assertTrue((bool) $category->status);

    $tag = $service->storeTag([
        'title' => 'Laravel',
        'description' => 'Laravel posts',
    ], true);
    $this->assertSame('laravel', $tag->slug);
    $this->assertTrue((bool) $tag->status);

    $blog = $service->storeBlog([
        'title' => 'my first post',
        'blog_category' => $category->id,
        'subtitle' => 'A subtitle',
        'author' => 'Jane',
        'description' => 'Blog body',
        'blog_tags' => [$tag->id],
    ], true);

    $this->assertSame('My First Post', $blog->title);
    $this->assertSame('my-first-post', $blog->slug);
    $this->assertSame(PublishStatus::Published->value, (int) $blog->isPublished);
    $this->assertTrue($blog->tags()->where('blog_tags.id', $tag->id)->exists());

    $updated = $service->updateBlog($blog, [
        'title' => 'updated post',
        'blog_category' => $category->id,
        'subtitle' => 'Updated subtitle',
        'author' => 'Jane',
        'description' => 'Updated body',
        'blog_tags' => [],
    ], false);
    $this->assertSame('Updated Post', $updated->title);
    $this->assertSame('updated-post', $updated->slug);
    $this->assertSame(PublishStatus::Draft->value, (int) $updated->isPublished);
    $this->assertSame(0, $updated->tags()->count());

    $review = $service->storeReview($blog, [
        'client_message' => '<b>Great article</b>',
        'rating' => 4,
    ], $user);
    $this->assertInstanceOf(BlogReview::class, $review);
    $this->assertSame('Great article', $review->client_message);
    $this->assertSame($user->id, (int) $review->user_id);
    $this->assertSame(0, (int) $review->status);

    $renamedCategory = $service->updateCategory($category, [
        'title' => 'Tech Updates',
        'description' => 'Updated category',
    ], false);
    $this->assertSame('Tech Updates', $renamedCategory->title);
    $this->assertSame('tech-updates', $renamedCategory->slug);
    $this->assertFalse((bool) $renamedCategory->status);

    $service->deleteTag($tag);
    $this->assertDatabaseMissing('blog_tags', ['id' => $tag->id]);

    $service->deleteCategory($renamedCategory);
    $this->assertNull($blog->fresh()->category_id);
    $this->assertDatabaseMissing('blog_categories', ['id' => $category->id]);

    $service->deleteBlog($blog);
    $this->assertDatabaseMissing('blogs', ['id' => $blog->id]);
});

test('newsletter store publish and delete', function () {
    Queue::fake();

    $active = new Subscriber;
    $active->email = 'active@example.test';
    $active->token = 'token-active';
    $active->status = 1;
    $active->save();

    $inactive = new Subscriber;
    $inactive->email = 'inactive@example.test';
    $inactive->token = 'token-inactive';
    $inactive->status = 0;
    $inactive->save();

    $service = $this->app->make(NewsletterService::class);
    $draft = $service->store([
        'title' => 'weekly update',
        'body' => 'Newsletter body',
    ], false);

    $this->assertInstanceOf(NewsLetter::class, $draft);
    $this->assertSame('Weekly Update', $draft->title);
    $this->assertSame(0, (int) $draft->isPublished);
    Queue::assertNothingPushed();

    $this->assertTrue($service->publish($draft));
    $this->assertFalse($service->publish($draft));
    $this->assertSame(1, (int) $draft->fresh()->isPublished);
    Queue::assertPushed(SendNewsLetterMail::class, 1);
    Queue::assertPushed(SendNewsLetterMail::class, function (SendNewsLetterMail $job) use ($active) {
        return $job->subscriber === $active->email;
    });

    $published = $service->store([
        'title' => 'immediate update',
        'body' => 'Body',
    ], true);
    $this->assertSame(1, (int) $published->isPublished);
    Queue::assertPushed(SendNewsLetterMail::class, 2);

    $service->delete($draft);
    $this->assertDatabaseMissing('news_letters', ['id' => $draft->id]);
});

test('property taxonomy service crud', function () {
    $service = $this->app->make(TaxonomyService::class);
    $owner = $this->makeUser([], 'User');

    $category = $service->storeCategory(['name' => 'Commercial Space'], true);
    $this->assertSame('commercial-space', $category->slug);
    $this->assertTrue((bool) $category->status);

    $subCategory = $service->storeSubCategory([
        'name' => 'Office Room',
        'category' => $category->id,
    ], true);
    $this->assertSame('office-room', $subCategory->slug);
    $this->assertTrue($subCategory->propertyCategories()->where('property_categories.id', $category->id)->exists());

    $updatedSubCategory = $service->updateSubCategory($subCategory, [
        'name' => 'Office Suite',
        'category' => $category->id,
    ], false);
    $this->assertSame('office-suite', $updatedSubCategory->slug);
    $this->assertFalse((bool) $updatedSubCategory->status);

    $status = $service->storeStatus(['title' => 'For Rent']);
    $this->assertSame('for-rent', $status->slug);
    $status = $service->updateStatus($status, ['title' => 'To Let']);
    $this->assertSame('to-let', $status->slug);

    $feature = $service->storeFeature(['title' => 'Lift', 'description' => 'Elevator']);
    $this->assertSame('lift', $feature->slug);
    $feature = $service->updateFeature($feature, ['title' => 'Elevator', 'description' => 'Updated']);
    $this->assertSame('elevator', $feature->slug);

    $property = $this->makeProperty([
        'property_category_id' => $category->id,
        'property_subcategory_id' => $subCategory->id,
        'property_status_id' => $status->id,
    ], $owner);

    $service->deleteFeature($feature);
    $this->assertDatabaseMissing('property_features', ['id' => $feature->id]);

    $service->deleteCategory($category);
    $this->assertNull(Property::find($property->id)->property_category_id);
    $this->assertDatabaseMissing('property_categories', ['id' => $category->id]);

    $service->deleteSubCategory($subCategory);
    $this->assertNull(Property::find($property->id)->property_subcategory_id);
    $this->assertDatabaseMissing('property_sub_categories', ['id' => $subCategory->id]);

    $service->deleteStatus($status);
    $this->assertNull(Property::find($property->id)->property_status_id);
    $this->assertDatabaseMissing('property_statuses', ['id' => $status->id]);
});

test('site content faq crud', function () {
    $service = $this->app->make(SiteContentService::class);

    $faq = $service->storeFaq([
        'question' => 'How do I buy?',
        'answer' => 'Contact the owner.',
        'video_id' => 'abc123',
    ], true);

    $this->assertInstanceOf(Faq::class, $faq);
    $this->assertSame('How do I buy?', $faq->question);
    $this->assertTrue((bool) $faq->status);

    $updated = $service->updateFaq($faq, [
        'question' => 'How do I sell?',
        'answer' => 'List your property.',
    ], false);

    $this->assertSame('How do I sell?', $updated->question);
    $this->assertNull($updated->video_id);
    $this->assertFalse((bool) $updated->status);

    $service->deleteFaq($updated);
    $this->assertDatabaseMissing('faqs', ['id' => $faq->id]);
});
