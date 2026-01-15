@extends('layouts.app')

@section('content')
<!--hero section  -->
<section id="hero" class="prevent-select">
  <div class="container-fluid position-relative w-100 h-full p-0">
    <!-- to change -->
    <img
      src="{{ asset('assets/img/products/hr03_handrail/hr03_01.jpg') }}"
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
      Modern Frameless Glass Handrial
    </h1>
  </div>

  <!-- hero text -->
  <div class="MainTextContainer">
    <h1 class="text-center MainTextTitle pb-3">
      Why choose Modern frameless glass handrail
    </h1>
    <div class="pb-3 MainTextContent text-center">
      <p class="mb-0 pb-3">
        The modern frameless glass handrail offers a sleek and contemporary design while also providing a highly functional and safe barrier for various applications, such as staircases, balconies, terraces, or decks. Frameless glass handrails are engineered to meet building codes and safety standards, ensuring they provide the necessary protection in terms of strength, height, and impact resistance. 
      </p>
      <p class="mb-0 pb-3">
        They are designed and installed to hold up against significant weight and force, ensuring safety in high-traffic areas or elevated spaces.Safety glass is tested to comply with international standards (such as ASTM or EN standards), ensuring that frameless glass handrails can withstand pressure and impact, especially important for balconies and decks where falls can be dangerous.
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
        src="{{ asset('assets/img/products/hr03_handrail/hr03_02.jpg') }}"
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
        src="{{ asset('assets/img/products/hr03_handrail/hr03_07.jpg') }}"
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
          src="{{ asset('assets/img/products/hr03_handrail/hr03_03.jpg') }}"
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
            Advantages of using Modern frameless glass handrail
          </h3>
          <span class="d-block pb-5 fs-5"
            >The modern frameless glass handrails offer safety without obstructing views, making them an excellent choice for spaces where maintaining an open feel is desired without compromising safety. 
          </span>
        </div>
        
        <div>
          <span class="d-block pb-5 fs-5"
            >Its ensure safety for children and pets, as the solid, continuous surface eliminates gaps or spaces where small children or pets could get through or trapped, unlike traditional railings with bars or spindles.
          </span>
        </div>

        <div>
          <span class="d-block pb-5 fs-5"
            >Their minimalist aesthetic, durability, and ability to enhance natural light and open views make them ideal for modern homes or commercial spaces. From maximizing views and light to providing a strong, impact-resistant safety barrier, frameless glass handrails are not only a stylish choice but also a highly functional and secure solution for balconies, staircases, and other elevated areas.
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
            TY– HR-03 Handrail
          </h3>
          <ul class="pb-5 fs-5">
            <li>Type - Frameless Glass Handrail</li>
            <li>Structure - Aluminum U Channel 6063-T6</li>
            <li>Fixing Kit Material - SS 304</li>
            <li>Cover Plate Material - SS 304 (Hairline/Mirror)</li>
            <li>Glass Seal Material - EPDM</li>
            <li>Glass Gasket Material - ABS</li>
            <li>Fixing Method - Anchor Bolt Type</li>
            <li>Glass -10mm/12mm/8+1.52+8 PVB Laminated</li>
          </ul>
        </div>

        <div>
          <h5 class="fs-4 fw-normal pb-1">Performance</h5>
          <ul class="fs-5">
            <li>Wind Pressure - ASCE 7-10</li>
            <li>Structure Design Ref - AS NZS 1170.2/AS 1288 BS 6180 : 2011</li>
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
        src="{{ asset('assets/img/products/hr03_handrail/hr03_08.jpg') }}"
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