@extends('layouts.app')

@section('content')
<!--hero section  -->
<section id="hero" class="prevent-select">
  <div class="container-fluid position-relative w-100 h-full p-0">
    <!-- to change -->
    <img
      src="{{ asset('assets/img/products/fld01_folding_door/fld01_1.bmp') }}"
      class="img-responsive w-100 h-100 position-absolute z-0 top-0 start-0"
      alt="picture"
      loading="lazy"
    />
    <h1
      class="overlay-text prevent-select"
      data-aos="fade-in"
      data-aos-duration="2000"
      data-aos-delay="50"
    >
      Folding Door
    </h1>
  </div>

  <!-- hero text -->
  <div class="MainTextContainer">
    <h1 class="text-center MainTextTitle pb-3">
      Why choose Bi-Fold door
    </h1>
    <div class="pb-3 MainTextContent text-center">
      <p class="mb-0 pb-3">
        The modern bi-folding doors offers a range of advantages that enhance the functionality, aesthetics, and value of both residential and commercial spaces. These doors are designed to maximize glass surface area, allowing for expansive views and a sophisticated, high-end appearance that enhances the visual appeal of your home or building. 
      </p>
      <p class="mb-0 pb-3">
        One of the biggest benefits of modern bi-folding doors is the ability to create a seamless transition between indoor and outdoor spaces. When fully opened, the panels fold neatly to one side, opening up an entire wall and providing an uninterrupted flow between the indoors and outdoors. 
      </p>
      <p class="mb-0">
        Modern bi-folding doors come with a wide range of customization options. You can choose from different frame materials, finishes, and colors to match your design preferences.Glass options, such as double-glazing, triple-glazing, or low-E glass, provide flexibility to improve insulation, energy efficiency, and privacy. Frosted or tinted glass is also available for additional privacy and design customization.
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
        src="{{ asset('assets/img/products/fld01_folding_door/fld01_2.bmp') }}"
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
        src="{{ asset('assets/img/products/drawings/fld01_drawing.png') }}"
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
          src="{{ asset('assets/img/products/fld01_folding_door/fld01_3.bmp') }}"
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
            Advantages of using Bi-Fold door
          </h3>
          <!--<h5 class="fs-4 fw-normal pb-1">Why Swing & Slides?</h5>-->
          <span class="d-block pb-5 fs-5"
            >Modern bi-folding doors are equipped with advanced tracking systems that ensure smooth and easy operation. It can partially open them for ventilation or fully fold them to open up an entire wall. 
          </span>
        </div>

        <div>
          <!--<h5 class="fs-4 fw-normal pb-1">Pricing</h5>-->
          <span class="d-block pb-5 fs-5"
            >Modern bi-folding doors offer a perfect blend of aesthetics, functionality, and energy efficiency. They allow for seamless indoor-outdoor living, maximize natural light, and improve ventilation, all while providing high security and low maintenance. 
          </span>
        </div>

        <div>
          <!--<h5 class="fs-4 fw-normal pb-1">10 Years Waranty</h5>-->
          <span class="d-block fs-5"
            >With sleek designs, customization options, and eco-friendly materials, modern bi-folding doors are an excellent choice for homeowners and businesses looking to create stylish, open, and versatile spaces. Their practicality and visual appeal also increase property value, making them a smart long-term investment.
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
            TY– FLD-01 Folding Door 
          </h3>
          <ul class="pb-5 fs-5">
            <li>Type - Slide & Folding</li>
            <li>Aluminum Alloy - 6063 - T5</li>
            <li>Aluminum Coating - PE Coating</li>
            <li>Glass - 8mm to 6+19+6 IGU</li>
            <li>Available Color - White, Dark Grey, Black</li>
            <li>Special Function Both - Slide & Fold Combine Action</li>
            <li>High Quality - Safety Hinge</li>
            <li>Limitation - Up to 3.0m Height</li>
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
        src="{{ asset('assets/img/products/fld01_folding_door/fld01_5.bmp') }}"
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