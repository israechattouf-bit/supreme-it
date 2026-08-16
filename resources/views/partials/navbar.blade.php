<div class="main-menu it-menu">
    <nav id="mobile-menu">
        <ul>

            {{-- Accueil --}}
            <li>
                <a href="{{ route('home') }}">Accueil</a>
            </li>

            {{-- À propos --}}
            <li>
                <a href="{{ route('about') }}">À propos</a>
            </li>
{{-- Services --}}
<li class="has-dropdown">
    <a href="{{ route('services') }}">Services</a>

    <ul class="submenu">

        <li>
            <a href="{{ route('service.web') }}">
                Développement Web
            </a>
        </li>

        <li>
            <a href="{{ route('service.uiux') }}">
                Design UI / UX
            </a>
        </li>

        <li>
            <a href="{{ route('service.applications') }}">
                Développement d'applications
            </a>
        </li>

        <li>
            <a href="{{ route('service.conseil') }}">
                Conseil Informatique
            </a>
        </li>

        <li>
            <a href="{{ route('service.support') }}">
                Support Technique
            </a>
        </li>

    </ul>
</li>
            {{-- Portfolio --}}
            <li class="has-dropdown">
                <a href="{{ route('portfolio') }}">Portfolio</a>

                <ul class="submenu">
                    <li>
                        <a href="{{ route('portfolio') }}">Tous</a>
                    </li>

                    <li>
                        <a href="{{ route('dev.web') }}">Développement Web</a>
                    </li>

                    <li>
                        <a href="{{ route('applications') }}">Applications</a>
                    </li>

                    <li>
                        <a href="{{ route('cybersecurite') }}">Cybersécurité</a>
                    </li>

                    <li>
                        <a href="{{ route('support.it') }}">Support IT</a>
                    </li>
                </ul>
            </li>

            {{-- Contact --}}
            <li>
                <a href="{{ route('contact') }}">Contact</a>
            </li>

        </ul>
    </nav>
</div>