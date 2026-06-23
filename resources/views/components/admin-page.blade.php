@props(['post'])

<x-page-head title="Admin">
    Blog
</x-page-head>

<x-blog-card-head :posts="$posts"/>
@foreach($posts as $post)
    <x-blog-table-cells />
@endforeach

<x-blog-card-end />
