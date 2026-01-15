@extends('layouts.app')

@section('content')
<!--hero section  -->
<section id="hero" class="prevent-select">
  <div class="container-fluid position-relative w-100 h-full p-0">
    <!-- to change -->
    <img
      src="{{ asset('assets/img/products/csw03_casement_window/csw03_1.jpg') }}"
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
      Modern Smart Window
    </h1>
  </div>

  <!-- hero text -->
  <div class="MainTextContainer">
    <h1 class="text-center MainTextTitle pb-3">
      Why choose Modern smart window
    </h1>
    <div class="pb-3 MainTextContent text-center">
      <p class="mb-0 pb-3">
        The modern smart window for a skylight offers a wide range of benefits that combine convenience, energy efficiency, and advanced technology. Skylights are already a great way to introduce natural light into a space, but adding smart functionality enhances their practicality and performance. 
      </p>
      <p class="mb-0 pb-3">
        Modern smart skylights can be automatically controlled through remote controls, smartphone apps, or even integrated home automation systems. Many modern smart skylights feature temperature, humidity, and CO2 sensors that trigger the skylight to open when air quality needs improvement, making them perfect for kitchens, bathrooms, or attics where ventilation is crucial. 
      </p>
      <p class="mb-0">
        Some smart skylights also come equipped with sensors that can automatically close the window when it starts raining or open it to improve ventilation based on indoor air quality or temperature.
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
        src="{{ asset('assets/img/products/csw03_casement_window/csw03_2.jpg') }}"
      />
    </div>
    <!-- product drawing -->
    <div
      data-aos="fade-up-left"
      data-aos-duration="2000"
      class="w-100 h-100 w-md-50"
    >
        <!-- to change -->
      <img
        class="img-responsive"
        alt="picture"
        loading="lazy"
        src="{{ asset('assets/img/products/drawings/csw03_drawing.png') }}"
      />
    </div>
  </div>
</section>

<!-- advantages -->
<section id="advantages" class="AdvantageContainer prevent-select">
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
          src="{{ asset('assets/img/products/csw03_casement_window/csw03_4.jpg') }}"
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
            Advantages of using Modern smart window
          </h3>
          <span class="d-block pb-5 fs-5"
            >
            Smart skylight window can be integrated into existing smart home ecosystems, allowing you to control them alongside other devices such as smart thermostats, lighting, and security systems.
          </span>
        </div>

        <div>
          <span class="d-block pb-5 fs-5"
            >Modern smart skylight window provides an exceptional combination of convenience, energy efficiency, and advanced technology. With features like automated control, weather sensors, energy-efficient materials, and seamless smart home integration, smart skylights offer the ultimate in comfort and customization.
          </span>
        </div>

        <div>
          <span class="d-block fs-5"
            >Whether you want to improve natural light, regulate indoor temperature, or enhance ventilation, smart skylights provide a versatile and modern solution that enhances the livability and value of any home.
          </span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- specifications -->
<section id="specifications" class="AdvantageContainer mb-md-5 prevent-select">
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
            TY– CSW-03 Casement Window
          </h3>
          <ul class="pb-5 fs-5">
            <li>Type - Casement Window</li>
            <li>Aluminum Alloy - 6063 - T5</li>
            <li>Aluminum Coating - PE Coating</li>
            <li>Glass - 5/6/8 mm</li>
            <li>Available Color - White, Champagne, Wooden, Dark Grey, Black</li>
            <li>KCQL Chain Type Electric Window Opener</li>
            <li>Stamped Total Length - 276mm</li>
            <li>Product Torque - 400 N</li>
            <li>Operating Voltage - 24 V DC</li>
            <li>Running Speed -10mm/Sec</li>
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
        src="{{ asset('assets/img/products/csw03_casement_window/csw03_3.jpg') }}"
      />
    </div>
  </div>
</section>

<!-- lead form -->
<section class="mainContainer position-relative prevent-select">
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