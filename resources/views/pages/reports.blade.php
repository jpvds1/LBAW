@include('layouts.app')

@section('title', 'Reports')

<p>giggers</p>

@section('content')
    <p>nate</p>
    <section id="reports">
        <div class= "top">
        <h2>All Reports:</h2>
        </div>
        @if ($reports->count() > 0)
            @foreach ($reports as $report)
            <article class="report">
                @include('partials.report', ['report' => $report])
            </article>
            @endforeach
        @else
            <p>No reports found.</p>
        @endif
    </section>
@endsection