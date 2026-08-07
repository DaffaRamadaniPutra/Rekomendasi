<div class="list-group shadow-sm">

    <a href="{{ route('dashboard') }}"
       class="list-group-item list-group-item-action
       {{ request()->routeIs('dashboard') ? 'active' : '' }}">

        Dashboard

    </a>

    <a href="{{ route('informasi') }}"
       class="list-group-item list-group-item-action
       {{ request()->routeIs('informasi') ? 'active' : '' }}">

        Informasi Sistem

    </a>

    <a href="{{ route('tentang') }}"
       class="list-group-item list-group-item-action
       {{ request()->routeIs('tentang') ? 'active' : '' }}">

        Tentang

    </a>

    <a href="{{ route('rekomendasi.objektif') }}"
       class="list-group-item list-group-item-action
       {{ request()->routeIs('rekomendasi.objektif') ? 'active' : '' }}">

        Rekomendasi Objektif

    </a>

    <a href="{{ route('ahp.user') }}"
       class="list-group-item list-group-item-action
       {{ request()->routeIs('ahp.user') ? 'active' : '' }}">

        AHP User

    </a>

    <a href="{{ route('rekomendasi.subjektif') }}"
       class="list-group-item list-group-item-action
       {{ request()->routeIs('rekomendasi.subjektif') ? 'active' : '' }}">

        Rekomendasi Subjektif

    </a>

</div>