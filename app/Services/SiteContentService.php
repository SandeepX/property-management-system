<?php

namespace App\Services;

use App\Models\AboutUs;
use App\CustomServices\ImageService;
use App\Models\Faq;
use App\Models\PricingPlan;
use App\Models\PrivacyPolicy;
use App\Models\SiteSetting;
use App\Models\Sponser;
use App\Models\TermCondition;
use App\Models\Testimonial;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

/**
 * CRUD and presentation logic for editable site content (about, FAQs,
 * testimonials, sponsors, pricing, legal pages and global settings).
 */
class SiteContentService
{
    /* ---------------------------------------------------------------------
     | About Us
     | -------------------------------------------------------------------*/

    public function updateAbout(array $data, ?UploadedFile $ceoImage = null, ?UploadedFile $bgImage = null): AboutUs
    {
        $about = AboutUs::first() ?: new AboutUs;

        $about->title = ucwords(strtolower((string) $data['title']));
        $about->ceo_message = $data['ceo_message'];
        $about->overview = $data['overview'];
        $about->our_mission = $data['our_mission'];
        $about->our_vision = $data['our_vision'];
        $about->our_statements = $data['our_statements'];

        $this->replaceImage($about, 'ceo_image', $ceoImage);
        $this->replaceImage($about, 'bg_image', $bgImage);

        $about->save();

        return $about;
    }

    /**
     * @return bool False when the column is not a supported image column.
     */
    public function deleteAboutImage(string $column): bool
    {
        $about = AboutUs::first();

        if (! $about || ! in_array($column, ['bg_image', 'ceo_image'], true)) {
            return false;
        }

        $oldFileName = $about->{$column};
        $about->{$column} = null;
        $about->save();

        if (! empty($oldFileName)) {
            ImageService::deleteImage($oldFileName);
        }

        return true;
    }

    /* ---------------------------------------------------------------------
     | FAQs
     | -------------------------------------------------------------------*/

    public function storeFaq(array $data, bool $active): Faq
    {
        $faq = new Faq;
        $faq->question = $data['question'];
        $faq->answer = $data['answer'];
        $faq->video_id = $data['video_id'] ?? null;
        $faq->status = $active;
        $faq->save();

        return $faq;
    }

    public function updateFaq(Faq $faq, array $data, bool $active): Faq
    {
        $faq->question = $data['question'];
        $faq->answer = $data['answer'];
        $faq->video_id = $data['video_id'] ?? null;
        $faq->status = $active;
        $faq->save();

        return $faq;
    }

    public function deleteFaq(Faq $faq): void
    {
        $faq->delete();
    }

    /* ---------------------------------------------------------------------
     | Testimonials
     | -------------------------------------------------------------------*/

    public function storeTestimonial(array $data, bool $active, ?UploadedFile $image = null): Testimonial
    {
        $testimonial = new Testimonial;
        $this->fillTestimonial($testimonial, $data, $active);

        if ($image) {
            $testimonial->client_image = ImageService::saveImage($image);
        }

        $testimonial->save();

        return $testimonial;
    }

    public function updateTestimonial(Testimonial $testimonial, array $data, bool $active, ?UploadedFile $image = null): Testimonial
    {
        $this->fillTestimonial($testimonial, $data, $active);
        $this->replaceImage($testimonial, 'client_image', $image);
        $testimonial->save();

        return $testimonial;
    }

    public function deleteTestimonial(Testimonial $testimonial): void
    {
        if (! empty($testimonial->client_image)) {
            ImageService::deleteImage($testimonial->client_image);
        }

        $testimonial->delete();
    }

    public function deleteTestimonialImage(Testimonial $testimonial): void
    {
        $this->clearImage($testimonial, 'client_image');
    }

    protected function fillTestimonial(Testimonial $testimonial, array $data, bool $active): void
    {
        $testimonial->client_name = ucwords(strtolower((string) $data['client_name']));
        $testimonial->client_company = $data['client_company'];
        $testimonial->client_position = $data['client_position'] ?? null;
        $testimonial->client_message = $data['client_message'];
        $testimonial->status = $active;
    }

    /* ---------------------------------------------------------------------
     | Sponsors
     | -------------------------------------------------------------------*/

    public function storeSponser(array $data, bool $active, ?UploadedFile $logo = null): Sponser
    {
        $sponser = new Sponser;
        $this->fillSponser($sponser, $data, $active);

        if ($logo) {
            $sponser->company_logo = ImageService::saveImage($logo);
        }

        $sponser->save();

        return $sponser;
    }

    public function updateSponser(Sponser $sponser, array $data, bool $active, ?UploadedFile $logo = null): Sponser
    {
        $this->fillSponser($sponser, $data, $active);
        $this->replaceImage($sponser, 'company_logo', $logo);
        $sponser->save();

        return $sponser;
    }

    public function deleteSponser(Sponser $sponser): void
    {
        if (! empty($sponser->company_logo)) {
            ImageService::deleteImage($sponser->company_logo);
        }

        $sponser->delete();
    }

    public function deleteSponserImage(Sponser $sponser): void
    {
        $this->clearImage($sponser, 'company_logo');
    }

    protected function fillSponser(Sponser $sponser, array $data, bool $active): void
    {
        $sponser->company_name = ucwords(strtolower((string) $data['company_name']));
        $sponser->company_website = $data['company_website'] ?? null;
        $sponser->status = $active;
    }

    /* ---------------------------------------------------------------------
     | Pricing plans
     | -------------------------------------------------------------------*/

    public function storePricingPlan(array $data, bool $active, bool $featured): PricingPlan
    {
        $plan = new PricingPlan;
        $this->fillPricingPlan($plan, $data, $active, $featured);
        $plan->save();

        return $plan;
    }

    public function updatePricingPlan(PricingPlan $plan, array $data, bool $active, bool $featured): PricingPlan
    {
        $this->fillPricingPlan($plan, $data, $active, $featured);
        $plan->save();

        return $plan;
    }

    public function deletePricingPlan(PricingPlan $plan): void
    {
        $plan->delete();
    }

    protected function fillPricingPlan(PricingPlan $plan, array $data, bool $active, bool $featured): void
    {
        $planName = ucwords(strtolower((string) $data['plan_name']));
        $features = array_filter((array) ($data['features'] ?? []));

        $plan->plan_name = $planName;
        $plan->slug = Str::slug($planName, '-');
        $plan->price = $data['price'];
        $plan->price_postfix = $data['price_postfix'];
        $plan->status = $active;
        $plan->isFeatured = $featured;
        $plan->features = ! empty($features) ? json_encode($features) : null;
    }

    /* ---------------------------------------------------------------------
     | Privacy policy
     | -------------------------------------------------------------------*/

    public function storePrivacyPolicies(array $topics, array $descriptions): void
    {
        foreach ($topics as $index => $topic) {
            $policy = new PrivacyPolicy;
            $policy->topic = $topic;
            $policy->description = count($descriptions) > $index ? ($descriptions[$index] ?? '') : '';
            $policy->save();
        }
    }

    public function updatePrivacyPolicy(PrivacyPolicy $policy, array $data): PrivacyPolicy
    {
        $policy->topic = $data['topic'];
        $policy->description = $data['description'];
        $policy->save();

        return $policy;
    }

    public function deletePrivacyPolicy(PrivacyPolicy $policy): void
    {
        $policy->delete();
    }

    /* ---------------------------------------------------------------------
     | Terms & conditions
     | -------------------------------------------------------------------*/

    public function storeTermConditions(array $topics, array $descriptions): void
    {
        foreach ($topics as $index => $topic) {
            $term = new TermCondition;
            $term->topic = $topic;
            $term->description = count($descriptions) > $index ? ($descriptions[$index] ?? '') : '';
            $term->save();
        }
    }

    public function updateTermCondition(TermCondition $term, array $data): TermCondition
    {
        $term->topic = $data['topic'];
        $term->description = $data['description'];
        $term->save();

        return $term;
    }

    public function deleteTermCondition(TermCondition $term): void
    {
        $term->delete();
    }

    /* ---------------------------------------------------------------------
     | Site settings
     | -------------------------------------------------------------------*/

    public function getSiteSetting(): SiteSetting
    {
        return SiteSetting::first() ?: new SiteSetting;
    }

    public function updateSiteSetting(
        array $data,
        ?UploadedFile $logo = null,
        ?UploadedFile $favicon = null
    ): SiteSetting {
        $setting = SiteSetting::first() ?: new SiteSetting;

        $setting->site_title = ucwords(strtolower((string) $data['site_title']));
        $setting->site_subtitle = ucwords(strtolower((string) $data['site_subtitle']));
        $setting->email = $data['email'];
        $setting->alt_email = $data['alt_email'] ?? null;
        $setting->phone = $data['phone'];
        $setting->mobile = $data['mobile'] ?? null;
        $setting->address = ucwords(strtolower((string) $data['address']));
        $setting->description = $data['description'];
        $setting->facebook = $data['facebook'] ?? null;
        $setting->twitter = $data['twitter'] ?? null;
        $setting->linkedin = $data['linkedin'] ?? null;
        $setting->instagram = $data['instagram'] ?? null;
        $setting->map_location = $data['map_location'] ?? null;
        $setting->copyright_text = $data['copyright_text'] ?? null;

        $this->replaceImage($setting, 'site_logo', $logo);
        $this->replaceImage($setting, 'site_favicon', $favicon);

        $setting->save();

        return $setting;
    }

    /* ---------------------------------------------------------------------
     | Helpers
     | -------------------------------------------------------------------*/

    protected function replaceImage($model, string $column, ?UploadedFile $image): void
    {
        if (! $image) {
            return;
        }

        $oldFileName = $model->{$column};
        $model->{$column} = ImageService::saveImage($image);

        if (! empty($oldFileName) && $oldFileName !== $model->{$column}) {
            ImageService::deleteImage($oldFileName);
        }
    }

    protected function clearImage($model, string $column): void
    {
        $oldFileName = $model->{$column};
        $model->{$column} = null;
        $model->save();

        if (! empty($oldFileName)) {
            ImageService::deleteImage($oldFileName);
        }
    }
}
