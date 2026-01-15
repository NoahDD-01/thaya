@extends('layouts.app')

@section('content')
<!--hero section  -->
<section id="hero" class="prevent-select">
  <div class="container-fluid position-relative w-100 h-full p-0">
    <!-- to change -->
    <img
      src="{{ asset('assets/img/products/csw02_casement_window/csw02_hero.png') }}"
      class="img-responsive w-100 h-100 position-absolute z-0 top-0 start-0"
      alt="picture"
      loading="lazy"
    />
    <h1
      class="overlay-text"
      data-aos="fade-in"
      data-aos-duration="2000"
      data-aos-delay="50"
    >
      Modern ThermalBreak Casement Window
    </h1>
  </div>

  <!-- hero text -->
  <div class="MainTextContainer">
    <h1 class="text-center MainTextTitle pb-3">
      Why choose Modern thermalbreak casement window
    </h1>
    <div class="pb-3 MainTextContent text-center">
      <p class="mb-0 pb-3">
       The modern thermal break casement windows offers several advantages, particularly in energy efficiency, comfort, and overall home performance. 
      </p>
      <p class="mb-0 pb-3">
        The thermal break design separates the interior and exterior aluminum or metal parts of the window frame with an insulating material. This minimizes heat conduction, keeping indoor spaces warmer in winter and cooler in summer. 
      </p>
      <p class="mb-0">
        The enhanced insulation also helps in reducing external noise, creating a quieter indoor environment. These windows are highly resistant to environmental factors like rain, wind, and UV exposure, making them suitable for various climates.
      </p>
    </div>
  </div>
</section>

<!-- product -->
<section id="product" class="ProductContainer prevent-select">
  <div
    class="w-100 d-flex flex-sm-column flex-column flex-md-row align-items-center gap-3 gap-md-1"
  >
    <!-- product pic -->
    <div
      data-aos="fade-down-right"
      data-aos-duration="2000"
      class="w-100 h-100 w-md-50"
    >
      <!-- to change -->
      <!-- product picture -->
      <img
        class="img-responsive"
        alt="picture"
        loading="lazy"
        src="{{ asset('assets/img/products/csw02_casement_window/csw02_2.bmp') }}"
      />
    </div>
    <!-- product drawing -->
    <div
      data-aos="fade-up-left"
      data-aos-duration="2000"
      class="w-100 h-100 w-md-50"
    >
      <img
        class="img-responsive"
        alt="picture"
        loading="lazy"
        src="{{ asset('assets/img/products/drawings/csw02_drawing.png') }}"
      />
    </div>
  </div>
</section>

<!-- advantages -->
<section id="advantages" class="prevent-select AdvantageContainer">
  <div
    class="p-2 p-md-0 w-100 d-flex flex-sm-column flex-column-reverse flex-md-row align-items-start gap-4"
  >
    <!-- product pic 2 -->
    <div class="w-100 h-100 w-md-50">
      <div
        data-aos="fade-right"
        data-aos-duration="1500"
        class="AdvantageImageContainer w-md-50"
      >
        <!-- to change -->
        <img
          class="AdvantageImage"
          alt="picture"
          loading="lazy"
          src="{{ asset('assets/img/products/csw02_casement_window/csw02_3.jpg') }}"
        />
      </div>
    </div>

    <!-- advantages -->
    <div
      data-aos="fade-left"
      data-aos-duration="1500"
      class="AdvantageImageContainer w-md-50"
    >
      <div class="d-flex h-100 flex-column gap-2 justify-content-lg-start">
        <div>
          <h3
            class="fs-3 fw-normal pt-5 pt-md-0 pb-2 mb-4 text-center text-md-start border-bottom border-3 border-success"
          >
            Advantages of using Modern thermalbreak casement window
          </h3>
          <span class="d-block pb-5 fs-5"
            >
            Modern thermal break casement windows are an excellent choice for both energy efficiency and overall home comfort, particularly in terms of acoustic performance and UV protection. The thermal break feature, which includes an insulating barrier between the interior and exterior frames, helps absorb sound vibrations, further reducing noise transfer. 
          </span>
        </div>

        <div>
          <span class="d-block fs-5"
            >In summary, modern thermal break casement windows not only provide significant energy savings and durability but also enhance acoustic comfort and protect against UV damage, making them a wise investment for any home.
          </span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- specifications -->
<section id="specifications" class="prevent-select AdvantageContainer mb-md-5">
  <div
    class="p-2 p-md-0 w-100 d-flex flex-sm-column flex-column flex-md-row align-items-start gap-4"
  >
    <!-- product specification -->
    <div class="mb-md-5 mb-lg-0 AdvantageImageContainer w-md-50">
      <div
        data-aos="fade-right"
        data-aos-duration="1500"
        class="d-flex h-100 flex-column gap-2 justify-content-lg-start"
      >
        <div>
          <h3
            class="fs-3 fw-normal pb-2 mb-4 text-center text-md-start border-bottom border-3 border-success"
          >
            TY– CSW-02 Casement Window
          </h3>
          <ul class="pb-5 fs-5">
            <li>Type - Casement Window</li>
            <li>Aluminum Alloy - 6063 - T5 (Thermal Break)</li>
            <li>Aluminum Coating - PE Coating</li>
            <li>Glass - 5mm to 5+15+15 IGU</li>
            <li>Available Color - White, Dark Grey, Wooden</li>
          </ul>
        </div>

        <div>
          <h5 class="fs-4 fw-normal pb-1">Performance</h5>
          <ul class="fs-5">
            <li>Airtightness - ASTM E 283</li>
            <li>Wind Pressure - ASCE 7-10</li>
            <li>Watertightness - ASTM E330</li>
          </ul>
        </div>
      </div>
    </div>

    <!-- product pic 3 -->
    <div
      data-aos="fade-left"
      data-aos-duration="1500"
      class="SpecificationImageContainer w-md-50"
    >
      <!-- to change -->
      <img
        class="SpecificationImage"
        alt="picture"
        loading="lazy"
        src="{{ asset('assets/img/products/csw02_casement_window/csw02_4.jpg') }}"
      />
    </div>
  </div>
</section>

<!-- lead form -->
<section class="prevent-select mainContainer position-relative">
  <img
    src="{{ asset('assets/img/products/leadForm.jpg') }}"
    alt="bg-sketch"
    loading="lazy"
    class="leadformBackground"
  />

  <!-- Contents -->
  <div class="row h-100 overflow-hidden justify-content-between p-0">
    <!-- Icons and Texts -->
    <div
      class="col-12 col-md-5 col-xl-4 h-75 d-flex flex-column gap-2 p-lg-5 justify-content-start"
    >
      <!-- One -->
      <div class="cardContainer position-relative d-flex">
        <div class="w-25 position-relative d-flex align-items-start">
          <div class="">
            <i class="fa-solid fa-building-columns" style="font-size: 45px"></i>
          </div>
          <div
            class="position-absolute bg-success rounded-circle"
            style="
              width: 40px;
              height: 40px;
              opacity: 0.5;
              transform: translate(30px, -10px);
            "
          ></div>
        </div>
        <div class="d-flex flex-column w-75 px-2">
          <div class="">
            <p class="h5 font-weight-bold">Architecture</p>
          </div>
          <p class="text-sm">We provide high-quality architecture services.</p>
        </div>
      </div>

      <!-- Two -->
      <div class="cardContainer position-relative d-flex">
        <div class="w-25 position-relative d-flex align-items-start">
          <div class="">
            <i class="fa-solid fa-compass-drafting" style="font-size: 45px"></i>
          </div>
          <div
            class="position-absolute bg-success rounded-circle"
            style="
              width: 40px;
              height: 40px;
              opacity: 0.5;
              transform: translate(30px, -10px);
            "
          ></div>
        </div>
        <div class="d-flex flex-column w-75 px-2">
          <div class="">
            <p class="h5 font-weight-bold">Interior Design</p>
          </div>
          <p class="text-sm">
            Our team offers unique and stylish architecture solutions.
          </p>
        </div>
      </div>

      <!-- Three -->
      <div class="cardContainer position-relative d-flex">
        <div class="w-25 position-relative d-flex align-items-start">
          <div class="">
            <i class="fa-regular fa-lightbulb" style="font-size: 55px"></i>
          </div>
          <div
            class="position-absolute bg-success rounded-circle"
            style="
              width: 40px;
              height: 40px;
              opacity: 0.5;
              transform: translate(30px, -10px);
            "
          ></div>
        </div>
        <div class="d-flex flex-column w-75 px-2">
          <div class="">
            <p class="h5 font-weight-bold">Lighting Design</p>
          </div>
          <p class="text-sm">
            Let our team design unique lighting for your home.
          </p>
        </div>
      </div>
    </div>

    <!-- Form -->
    <div
      id="form"
      class="googleFormContainer col-12 col-md-7 col-xl-4 col-xl-6 pt-3 pb-5 p-0 mb-5"
    >
      <div class="px-3 px-md-0">
        <p
          class="text-uppercase h3 font-weight-bold text-success pt-5 pt-md-0 pl-md-2"
        >
          Find out the price of your home
        </p>
        <p class="text-uppercase h5 text-success pl-md-2">
          We will contact you within 24 hours
        </p>
      </div>
      <div class="w-100 h-100 rounded-5 pt-md-3 pb-5">
        <iframe
          class="w-100 h-100 bg-white bg-opacity-80 shadow-lg rounded-lg pb-3"
          src="https://docs.google.com/forms/d/e/1FAIpQLScLrdW7wT6PHzyeY3_OpEK0ij-FkEgh0QbRbMYHV08kqnquwA/viewform?embedded=true"
          width="100%"
          height="100%"
        >
          Loading…
        </iframe>
      </div>
    </div>
  </div>
</section>
@endsection
