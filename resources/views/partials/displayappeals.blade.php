<section id="appeals">
    <div class="top justify-content-center">
        <h2>All Appeals:</h2>
    </div>
    @if ($appeals->count() > 0)
    @foreach ($appeals as $appeal)
    <article class="report">
        @include('partials.appeal', ['appeal' => $appeal])
    </article>
    @endforeach
    @else
    <p>No appeals found.</p>
    @endif
</section>