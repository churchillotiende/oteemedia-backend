<x-nav.side.header title="Projects" />
<x-nav.side.menu title="Proposals" icon="la-layer-group">
    <x-nav.side.link title="Proposals" href="{{ route('partners.proposals') }}" />
</x-nav.side.menu>
<x-nav.side.menu title="Projects" icon="la-rocket">
    <x-nav.side.link title="Home" href="{{ route('partner.project-dashboard') }}" />
    <x-nav.side.link title="Projects" href="{{ route('partner.projects-list') }}" />
    <x-nav.side.link title="Discuss" href="{{ route('partner.discuss') }}" />
</x-nav.side.menu>
@can('reports.view')
    <x-nav.side.menu title="Reports" icon="la-rocket">
        <x-nav.side.link title="Asset" href="{{ route('partner.asset-report') }}" />
        <x-nav.side.link title="Budget" href="{{ route('partner.budget-report') }}" />
        <x-nav.side.link title="Milestone" href="{{ route('partner.milestone-report') }}" />
        <x-nav.side.link title="Projects" href="{{ route('partner.project-reports') }}" />
        <x-nav.side.link title="Tasks" href="{{ route('partner.task-report') }}" />

    </x-nav.side.menu>
@endcan
<x-nav.side.header title="Knowledgebase" />
<x-nav.side.menu title="Knowledgebase" icon="la-question">
    <x-nav.side.link title="Publications" href="{{ route('knowledgebase.publications') }}" />
</x-nav.side.menu>
