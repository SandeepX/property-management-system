<div class="blog-left-side">

    <div class="recent-prop">
        <h4>Recent Properties</h4>
        <div class="s-border"></div>

        @include('frontend.pages.partials.recent-properties')
    </div>
    <div class="category-blog">
        <h4>Category</h4>
        <div class="s-border"></div>
        <ul class="category-blog-ul">

            @foreach($blogCategories as $category)
                <li><a href="{{route('fe.category.blogs',$category->slug)}}">{{$category->title}} <span>({{count($category->blogs)}})</span> </a></li>
            @endforeach

        </ul>
    </div>
    <div class="tags-blog">
        <h4>Tags</h4>
        <div class="s-border"></div>
        <ul class="tags-blog-ul">
            @foreach($tags as $tag)
                <li><a href="{{route('fe.tag.blogs',$tag->slug)}}">{{$tag->title}}</a></li>
            @endforeach

        </ul>

    </div>
</div>