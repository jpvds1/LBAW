<section id="reports">
    <div class="top justify-content-center">
        <h2>All Reports:</h2>
    </div>
    <div class="d-flex flex-column">
    @if ($reports->count() > 0)
    @foreach ($reports as $report)
    <article class="border border-4 border-tertiary p-3 m-3">
        @include('partials.report', ['report' => $report])
    </article>
    @endforeach
    @else
    <p>No reports found.</p>
    @endif
    </div>
</section>