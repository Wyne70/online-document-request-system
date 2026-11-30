{{--
    Breadcrumb trail.
    Usage: <x-sidebar :crabs="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Current']]" />
--}}
@props(['crumbs' => []])

<nav class="breadcrumb" aria-label="Breadcrumb">
    @foreach ($crumbs as $i => $crumb)
        @if (!empty($crumb['url']) && $i < count($crumbs) - 1)
            <a href="{{ $crumb['url'] }}">{{ $crumb['label'] }}</a>
        @else
            <span aria-current="page">{{ $crumb['label'] }}</span>
        @endif
        @if ($i < count($crumbs) - 1)
            <span class="sep" aria-hidden="true">/</span>
        @endif
    @endforeach
</nav>
