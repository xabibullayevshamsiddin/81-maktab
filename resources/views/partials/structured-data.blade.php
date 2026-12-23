{{--
  Google uchun tuzilgan ma'lumot (schema.org JSON-LD): maktab tashkiloti va sayt qidiruvi.
  Faqat bosh sahifada chiqadi. Yangilik maqolalari uchun posts/show.blade.php da alohida beriladi.
  Ma'lumotlar admin Sozlamalar sahifasidan olinadi (telefon, email, manzil, ijtimoiy tarmoqlar).
--}}
@php
  $siteUrl = rtrim(url('/'), '/');
  $schoolId = $siteUrl.'/#school';
  $socials = array_values(array_filter([
      \App\Models\SiteSetting::get('social_telegram') ?: 'https://t.me/tashabbus81IDUM',
      \App\Models\SiteSetting::get('social_instagram') ?: 'https://www.instagram.com/81_idum/',
      \App\Models\SiteSetting::get('social_facebook') ?: 'https://www.facebook.com/groups/751099325082714',
      \App\Models\SiteSetting::get('social_youtube') ?: 'https://www.youtube.com/@81-idum',
  ]));

  $school = array_filter([
      '@type' => 'School',
      '@id' => $schoolId,
      'name' => "81-sonli ixtisoslashtirilgan davlat umumta'lim maktabi",
      'alternateName' => ['81-IDUM', '81-maktab', '81-sonli maktab', '81-school', 'Школа №81'],
      'url' => $siteUrl.'/',
      'logo' => [
          '@type' => 'ImageObject',
          'url' => seo_absolute_url('temp/img/photo_2026-02-06_11-05-24-2.jpg'),
          'width' => 624,
          'height' => 627,
      ],
      'image' => seo_absolute_url('temp/img/og-image.jpg'),
      'telephone' => \App\Models\SiteSetting::get('school_phone') ?: '+99890-958-00-67',
      'email' => school_email() ?: null,
      'address' => [
          '@type' => 'PostalAddress',
          'streetAddress' => trim((string) \App\Models\SiteSetting::get('school_address')) ?: __('public.layout.address'),
          'addressLocality' => 'Toshkent',
          'addressRegion' => 'Toshkent shahri',
          'addressCountry' => 'UZ',
      ],
      'sameAs' => $socials,
  ], fn ($value) => $value !== null && $value !== '' && $value !== []);

  $graph = [
      $school,
      [
          '@type' => 'WebSite',
          '@id' => $siteUrl.'/#website',
          'url' => $siteUrl.'/',
          'name' => '81-IDUM',
          'inLanguage' => ['uz', 'ru', 'en'],
          'publisher' => ['@id' => $schoolId],
          'potentialAction' => [
              '@type' => 'SearchAction',
              'target' => ['@type' => 'EntryPoint', 'urlTemplate' => route('search').'?q={search_term_string}'],
              'query-input' => 'required name=search_term_string',
          ],
      ],
  ];
  $schemaJson = json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP);
@endphp
<script type="application/ld+json">{!! $schemaJson !!}</script>
