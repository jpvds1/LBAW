@if ($projects->count() > 0)
@foreach ($projects as $project)
<article class="m-4 mt-0">
    @include('partials.project', ['project' => $project])
</article>
@endforeach
@else
<p>No projects found.</p>
@endif