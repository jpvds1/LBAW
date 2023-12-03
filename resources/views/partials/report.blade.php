<div class="report_info">
    <article class="top_rep">
        @if($report->target == "project")
            <h3 class="title"><a href = "/project/{{ $report->idproject }}">{{ $report->getProject()->name }}</a></h3>
            <p>{{ $report->reason }}</p>
        @else
            <h3 class="title"><a href = "/user/{{ $report->iduser }}">{{ $report->getUser()->username }}</a></h3>
            <p>{{ $report->reason }}</p>
        @endif
        <h4 class="reporter">Reported by:<a href = "/user/{{ $report->idreporter }}">{{ $report->getReporter()->username }}</a></h3>
    </article>
</div>