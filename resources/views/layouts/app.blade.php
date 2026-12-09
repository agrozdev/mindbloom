<!DOCTYPE html>
<html lang="bg">

<head>
  {{-- Keep each @yield on its own line: Blade's single-pass compiler leaves a
       second @yield uncompiled when it sits on the same line right after @else
       (rendered "@yield('title', ...)" literally into <title> on /services and
       every /blog/* page). --}}
  @hasSection('meta_title')
    <title>@yield('meta_title')</title>
  @else
    <title>@yield('title', 'MindBloom') | Пространството, в което промяната намира своя път</title>
  @endif
  <meta charset="UTF-8" />
  <meta name="description" content="@yield('meta_description', 'MindBloom — пространството, в което промяната намира своя път, във Варна с индивидуална терапия, групова терапия и уъркшопи.')" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  @if (config('app.noindex'))
    <meta name="robots" content="noindex, nofollow" />
  @else
    {{-- A view can override with @section('meta_robots', 'noindex, follow') --}}
    <meta name="robots" content="@yield('meta_robots', 'index, follow')" />
  @endif
  {{-- Self-referencing canonical, built from APP_URL so scheme/host stay fixed
       regardless of how the request arrived (www/non-www, http/https). A view
       can point it elsewhere with @section('canonical', '...'). --}}
  @hasSection('canonical')
    <link rel="canonical" href="@yield('canonical')" />
  @else
    <link rel="canonical" href="{{ rtrim(config('app.url'), '/') }}/{{ ltrim(request()->path(), '/') }}" />
  @endif
  @if (config('services.google.site_verification'))
    <meta name="google-site-verification" content="{{ config('services.google.site_verification') }}" />
  @endif
  {{-- Open Graph / Twitter Card. Sitewide defaults below (same copy as the
       plain <title>/description defaults above); a view can override any
       of these with @section('og_title', ...) / og_description / og_image
       / og_type - blog/show.blade.php already does, see there for the
       pattern to copy on other content-bearing pages. --}}
  <meta property="og:type" content="@yield('og_type', 'website')" />
  <meta property="og:site_name" content="MindBloom" />
  <meta property="og:locale" content="bg_BG" />
  <meta property="og:url" content="{{ url()->current() }}" />
  <meta property="og:title" content="@yield('og_title', 'MindBloom | Пространството, в което промяната намира своя път')" />
  <meta property="og:description" content="@yield('og_description', 'MindBloom — пространството, в което промяната намира своя път, във Варна с индивидуална терапия, групова терапия и уъркшопи.')" />
  <meta property="og:image" content="@yield('og_image', asset('images/logo-mindbloom.png'))" />
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="@yield('og_title', 'MindBloom | Пространството, в което промяната намира своя път')" />
  <meta name="twitter:description" content="@yield('og_description', 'MindBloom — пространството, в което промяната намира своя път, във Варна с индивидуална терапия, групова терапия и уъркшопи.')" />
  <meta name="twitter:image" content="@yield('og_image', asset('images/logo-mindbloom.png'))" />
  <link rel="icon" href="{{ asset('images/favicon.ico') }}" sizes="any" />
  <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32x32.png') }}" />
  <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/favicon-16x16.png') }}" />
  <link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}" />
  <meta name="theme-color" content="#A31C1C" />
  @if (config('services.google.analytics_id'))
    {{-- Google Analytics: defined here but not loaded (basic consent mode).
         window.loadGoogleAnalytics() is only called from cookie-consent.js once
         the visitor accepts cookies (or already has), so nothing is sent to
         Google before consent. --}}
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag() { dataLayer.push(arguments); }
      window.gaMeasurementId = '{{ config('services.google.analytics_id') }}';
      window.loadGoogleAnalytics = function () {
        window['ga-disable-' + window.gaMeasurementId] = false;
        if (window.gaLoaded) {
          gtag('consent', 'update', { analytics_storage: 'granted' });
          return;
        }
        window.gaLoaded = true;
        gtag('consent', 'default', {
          analytics_storage: 'granted',
          ad_storage: 'denied',
          ad_user_data: 'denied',
          ad_personalization: 'denied',
        });
        var s = document.createElement('script');
        s.async = true;
        s.src = 'https://www.googletagmanager.com/gtag/js?id=' + window.gaMeasurementId;
        document.head.appendChild(s);
        gtag('js', new Date());
        gtag('config', window.gaMeasurementId);
      };
    </script>
  @endif
  @if (config('services.meta.pixel_id'))
    {{-- Meta Pixel: defined here but not fired. Meta has no consent-mode API
         like Google's, so instead window.loadMetaPixel() is only called from
         cookie-consent.js once the visitor accepts cookies (or already has). --}}
    <script>
      window.loadMetaPixel = function () {
        if (window.fbq) return;
        !function(f,b,e,v,n,t,s)
        {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
        n.callMethod.apply(n,arguments):n.queue.push(arguments)};
        if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
        n.queue=[];t=b.createElement(e);t.async=!0;
        t.src=v;s=b.getElementsByTagName(e)[0];
        s.parentNode.insertBefore(t,s)}(window, document,'script',
        'https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', '{{ config('services.meta.pixel_id') }}');
        fbq('track', 'PageView');
      };
    </script>
  @endif
  <link
    href="https://fonts.googleapis.com/css2?family=Marck+Script&family=Lato:wght@300;400;700&display=swap"
    rel="stylesheet" />
  <link
    href="https://fonts.googleapis.com/css?family=Material+Icons%7CMaterial+Icons+Outlined%7CMaterial+Icons+Two+Tone%7CMaterial+Icons+Round%7CMaterial+Icons+Sharp"
    rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('vendors/owl-carousel/assets/owl.carousel.min.css') }}" />
  <link rel="stylesheet" href="{{ asset('vendors/arcticmodal/jquery.arcticmodal-0.3.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/fontawesome-all.min.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}" />
  <link rel="stylesheet" href="{{ asset('css/responsive.css') }}" />
  {{-- Red theme override, colors from the MindBloom logo. Remove this line to revert to the original blue theme. --}}
  <link rel="stylesheet" href="{{ asset('css/theme-red.css') }}" />
  @stack('styles')
  @stack('head-scripts')
  {{-- Site-wide entity graph. Every page reuses #business / #website by @id;
       page templates push their own nodes (BlogPosting, Event, Service,
       BreadcrumbList) via @stack('schema'). --}}
  <script type="application/ld+json">
{!! json_encode([
    {{-- @@ escapes Blade's own @context/@endcontext directive, which otherwise
         text-matches this literal schema.org key and corrupts it at compile time. --}}
    '@@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'Psychologist',
            '@id' => route('home') . '#business',
            'name' => 'MindBloom',
            'url' => route('home'),
            'logo' => asset('images/logo-mindbloom.png'),
            'image' => asset('images/logo-mindbloom.png'),
            'telephone' => '+359897416375',
            'email' => 'info@mindbloombg.com',
            'priceRange' => '$$',
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => 'Varna',
                'addressCountry' => 'BG',
            ],
            'areaServed' => [
                ['@type' => 'City', 'name' => 'Varna'],
                ['@type' => 'Country', 'name' => 'Bulgaria'],
            ],
            'availableChannel' => [
                '@type' => 'ServiceChannel',
                'name' => 'Онлайн сесии',
                'availableLanguage' => ['bg'],
            ],
            'openingHoursSpecification' => [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
                'opens' => '09:00',
                'closes' => '18:00',
            ],
            'sameAs' => [
                'https://www.facebook.com/mybio.net',
            ],
        ],
        [
            '@type' => 'WebSite',
            '@id' => route('home') . '#website',
            'url' => route('home'),
            'name' => 'MindBloom',
            'inLanguage' => 'bg',
            'publisher' => ['@id' => route('home') . '#business'],
        ],
    ],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
  </script>
  @stack('schema')
</head>

<body class="mad-body--scheme-brown">
  <div class="mad-preloader"></div>
  <div id="mad-page-wrapper" class="mad-page-wrapper">
    @hasSection('header')
      @yield('header')
    @else
      @include('partials.header')
    @endif

    <main>
      @yield('content')
    </main>

    @include('partials.footer')
  </div>

  @include('partials.cookie-consent')
  @include('partials.phone-fab')

  <script src="{{ asset('vendors/modernizr.js') }}"></script>
  <script src="{{ asset('vendors/jquery-3.6.0.min.js') }}"></script>
  <script src="{{ asset('vendors/jquery.easing.1.3.min.js') }}"></script>
  <script src="{{ asset('vendors/monkeysan.jquery.nav.1.0.js') }}"></script>
  <script src="{{ asset('vendors/owl-carousel/owl.carousel.min.js') }}"></script>
  <script src="{{ asset('vendors/arcticmodal/jquery.arcticmodal-0.3.min.js') }}"></script>
  <script src="{{ asset('vendors/monkeysan.validator.min.js') }}"></script>
  <script src="{{ asset('vendors/jquery.parallax-1.1.3.min.js') }}"></script>
  <script src="{{ asset('vendors/mad.customselect.js') }}"></script>
  <script src="{{ asset('vendors/handlebars-v4.0.5.min.js') }}"></script>
  <script src="{{ asset('vendors/retina.min.js') }}"></script>
  <script src="{{ asset('js/modules/mad.alert-box.min.js') }}"></script>
  <script src="{{ asset('js/modules/mad.sticky-header-section.min.js') }}"></script>
  <script src="{{ asset('js/mad.app.js') }}"></script>
  <script src="{{ asset('js/cookie-consent.js') }}"></script>
  <script src="{{ asset('js/mad.ui.js') }}"></script>
  <script src="{{ asset('js/form-validation.js') }}"></script>
  @stack('scripts')
</body>

</html>
