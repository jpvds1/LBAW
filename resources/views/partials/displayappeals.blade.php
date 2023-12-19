<section id="appeals">
    <div class="top justify-content-center">
        <h2>All Appeals:</h2>
    </div>
    <div class="d-flex flex-column">
    @if ($appeals->count() > 0)
    @foreach ($appeals as $appeal)
    <article class="border border-4 border-tertiary p-3 m-3">
        @include('partials.appeal', ['appeal' => $appeal])
    </article>
    @endforeach
    @else
    <p>No appeals found.</p>
    @endif
    </div>
</section>