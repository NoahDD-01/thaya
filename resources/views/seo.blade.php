{{-- meta tags  --}}
<meta name="keywords" content="{{ $seo->keywords }}" />
<link href="{{ asset('assets/dbImg/seo/'.$seo->image) }}" rel="icon" sizes="32x32" type="image/png">
<link href="https://www.thayaengineering.com/" rel="canonical" />

<!-- Primary Meta Tags -->
<title>THAYA Engineering Co.,Ltd</title>
<meta name="title" content="{{ $seo->title }}">
<meta name="description" content="{{ $seo->description }}">

<!-- Open Graph / Facebook -->
<meta property="og:type" content="website">
<meta property="og:url" content="https://www.thayaengineering.com/">
<meta property="og:title" content="{{ $seo->social_title }}">
<meta property="og:description" content="{{ $seo->social_description }}">
<meta property="og:site_name" content="THAYA Engineering Co.,Ltd"/>
<meta property="og:image" content="{{ asset('assets/dbImg/seo/'.$seo->image) }}">

<!-- Twitter -->
<meta property="twitter:card" content="summary_large_image">
<meta property="twitter:url" content="https://www.thayaengineering.com/">
<meta property="twitter:title" content="{{ $seo->social_title }}">
<meta property="twitter:description" content="{{ $seo->social_description }}">
<meta property="twitter:image" content="{{ asset('assets/dbImg/seo/'.$seo->image) }}">
