// anchor in page
$(window).bind("load", function () {
  "use strict";
  $(function () {
    $('a[href^="#"]').click(function () {
      if ($($(this).attr("href")).length) {
        var p = $($(this).attr("href")).offset();
        if ($(window).width() > 768) {
          $("html,body").animate(
            {
              scrollTop: p.top,
            },
            600
          );
        } else {
          $("html,body").animate(
            {
              scrollTop: p.top,
            },
            600
          );
        }
      }
      return false;
    });
  });
});

// anchor top page #
$(window).bind("load", function () {
  "use strict";
  var hash = location.hash;
  if (hash) {
    var p1 = $(hash).offset();
    if ($(window).width() > 768) {
      $("html,body").animate(
        {
          scrollTop: p1.top,
        },
        600
      );
    } else {
      $("html,body").animate(
        {
          scrollTop: p1.top,
        },
        600
      );
    }
  }
});

//totop
$(document).ready(function () {
  "use strict";
  scrolleffect();
  btnreservation();
  
  /*------menu------*/
  $("#toggle-menu").click(function (e) {
    e.preventDefault();
    $(".hamburger").toggleClass("active");
    $(".header_wrap").toggleClass("active");
    if ($(".is-menu.active").length) {
      $(".menu").toggleClass("delay");
      setTimeout(() => {
        $(".menu").toggleClass("delay");
      }, 2);
    }
    $(".is-menu").toggleClass("active");
  });

  /*------p_faq------*/
  if ($(".p_faq").length) {
    $(".accordion_item.active .accordion_desc").slideDown();
    $(".accordion_heading").click(function () {
      $(this).parent().toggleClass("active");
      $(this).parent().children(".accordion_desc").slideToggle();
      $(this).parent().children(".accordion_desc").toggleClass("active");
    });
  }

  /*------p_contact------*/
  if ($(".p_contact").length > 0) {
    checkPolicy();
  }

  /*------p_reservation------*/
  if ($(".p_reservation").length > 0) {
    searchReservation(
      ".date-input",
      "hidSELECTHAKSU",
      "hidROOM",
      "#schedule",
      "hidSELECTadult",
      "#chkpsn",
      "minPrice",
      "maxPrice",
      "hiddispunit",
      ".is-submit"
    );
    new Calendar(".date-input");
  }

  /*------p_information------*/
  if ($(".p_information").length) {
    new Ukiyo(".ukiyo");

    const infiniteSlider = new Swiper("#information_gallery", {
      loop: true,
      slidesPerView: "auto",
      speed: 8000,
      allowTouchMove: false,
      autoplay: {
        delay: 0,
        disableOnInteraction: true,
      },
    });
  }

  if ($(".p_goods").length) {
    const swiper_event = new Swiper(".goods_slider", {
      effect: "fade",
      autoplay: {
        delay: 4000,
        disableOnInteraction: false,
      },
      allowTouchMove: false,
      pagination: {
        el: ".swiper-pagination",
        clickable: true,
      },
    });

    $("#goods_box #coverFrame").addClass("letuanan");

    let getItems = document.querySelectorAll(".goods_product_item");
    getItems.forEach((item) => {
      const sliders = item.querySelectorAll(".goods_slider .swiper-slide ").length;
      if (sliders <= 1) {
        const getPagination = item.querySelector(".swiper-pagination");
        getPagination.style.display = "none";
      }
    });
  }

  if ($(".p_about").length > 0) {
    conceptscroll();

    const about_gallery = new Swiper(".about_gallery_list", {
      loop: true,
      slidesPerView: "auto",
      speed: 18000,
      allowTouchMove: false,
      autoplay: {
        delay: 0,
        disableOnInteraction: true,
      },
    });

    $("#about_attraction .about_attraction_item").on("click", function () {
      var a = $(this).find("a");
      if (a.length > 0) {
        var href = a.attr("href");
        if (a.attr("target") == "_blank") {
          window.open(href);
        } else {
          location.href = href;
        }
      }
    });

    $(window).scroll(function () {
      var aboutMovieTop = $("#about_movie").offset().top;
      var scrollTop = $(window).scrollTop();
      var windowHeight = $(window).height();
      if (scrollTop + windowHeight > aboutMovieTop) {
        $(".summary_table_bg").addClass("active");
      } else {
        $(".summary_table_bg").removeClass("active");
      }
    });

    new VenoBox({
      selector: ".is-youtube",
    });
  }

  if ($(".p_room").length > 0) {
    scroll_text();

    $("#room_book .room_each_item").on("click", function () {
      var a = $(this).find("a");
      if (a.length > 0) {
        var href = a.attr("href");
        if (a.attr("target") == "_blank") {
          window.open(href);
        } else {
          location.href = href;
        }
      }
    });
  }

  if ($(".p_dishe").length > 0) {
    disheEffect();

    var swiper = new Swiper(".dishe_features_slider", {
      allowTouchMove: false,
      autoplay: {
        delay: 5000,
        disableOnInteraction: true,
      },
      speed: 500,
      loop: true,
      on: {
        init: function () {
          $(".swiper-progress-bar").removeClass("animate");
          $(".swiper-progress-bar").removeClass("active");
          $(".swiper-progress-bar").eq(0).addClass("animate");
          $(".swiper-progress-bar").eq(0).addClass("active");
        },
        slideChangeTransitionStart: function () {
          $(".swiper-progress-bar").removeClass("animate");
          $(".swiper-progress-bar").removeClass("active");
          $(".swiper-progress-bar").eq(0).addClass("active");
        },
        slideChangeTransitionEnd: function () {
          $(".swiper-progress-bar").eq(0).addClass("animate");
        },
      },
    });

    new VenoBox({
      selector: '.js-gallery',
      numeration: true,
      infinigall: true,
      share: false,
      spinner: 'wave'
    });

  }

  /*------no_link------*/
  $('a[href*="no_link"]').attr("href", "javascript:void(0);");
});

function scrolleffect() {
  var controller = new ScrollMagic.Controller();
  $(".js_effect").each(function () {
    var headerScene = new ScrollMagic.Scene({
      triggerElement: this,
      offset: -250,
      reverse: false,
    })
      .setClassToggle(this, "js_active")
      .addTo(controller);
  });

  $(".room_effect").each(function () {
    var headerScene = new ScrollMagic.Scene({
      triggerElement: this,
      offset: -350,
    })
      .setClassToggle(this, "room_active")
      .addTo(controller);
  });
}

function checkPolicy() {
  $('.accept_box [type="checkbox"]').click(function (e) {
    e.stopPropagation();
    if ($(this).is(":checked")) {
      $(".accept_box").addClass("active");
    } else {
      $(".accept_box").removeClass("active");
    }
  });
}

// Calendar
class Calendar {
  constructor(inputSelector) {
    this.input = document.querySelector(inputSelector);
    this.form = document.querySelector("#form_reservation");
    this.inputCalendar = document.querySelector(".is_calendar");
    this.popupContainer = null;
    this.monthContainer = null;
    this.tableContainer = null;
    this.table = document.createElement("table");
    this.months = ["一月","二月","三月","四月","五月","六月","七月","八月","九月","十月","十一月","十二月",];

    this.selectedMonth = new Date().getMonth();
    this.selectedYear = new Date().getFullYear();

    this.buildCalendar();
    this.setMainEventListener();
  }

  buildCalendar() {
    this.popupContainer = document.createElement("div");
    this.popupContainer.classList.add("calendar-popup");
    this.inputCalendar.appendChild(this.popupContainer);

    this.monthContainer = document.createElement("div");
    this.monthContainer.classList.add("month-and-year");
    this.monthContainer.innerHTML = `<h4>${this.getMonth()} ${this.getYear()}</h4>`;
    this.popupContainer.appendChild(this.monthContainer);

    this.createButtons();

    this.populateTable(this.selectedMonth, this.selectedYear);
  }

  createButtons() {
    const prev = document.createElement("button");
    prev.classList.add("button", "prev");
    prev.innerHTML = "<i class='icon_arrow prev'></i>";
    const next = document.createElement("button");
    next.classList.add("button", "next");
    next.innerHTML = "<i class='icon_arrow next'></i>";

    prev.addEventListener("click", (e) => {
      e.preventDefault();
      this.updateMonth(this.selectedMonth - 1);
    });

    next.addEventListener("click", (e) => {
      e.preventDefault();
      this.updateMonth(this.selectedMonth + 1);
    });

    this.popupContainer.appendChild(prev);
    this.popupContainer.appendChild(next);
  }

  populateTable(month, year) {
    this.table.innerHTML = "";
    const namesRow = document.createElement("tr");
    ["日", "月", "火", "水", "木", "金", "土"].forEach((name) => {
      const th = document.createElement("th");
      th.innerHTML = name;
      namesRow.appendChild(th);
    });
    this.table.appendChild(namesRow);

    const tempDate = new Date(year, month, 1);
    let firstMonthDay = tempDate.getDay();
    firstMonthDay = firstMonthDay === 0 ? 7 : tempDate.getDay();

    const daysInMonth = this.getDaysInMonth(month, year);
    const j = daysInMonth + firstMonthDay - 1;

    let tr = document.createElement("tr");

    if (firstMonthDay - 1 !== 0) {
      tr = document.createElement("tr");
      this.table.appendChild(tr);
    }

    for (let i = 0; i < firstMonthDay - 1; i++) {
      const td = document.createElement("td");
      td.innerHTML = "";
      tr.appendChild(td);
    }

    for (let i = firstMonthDay - 1; i < j; i++) {
      if (i % 7 === 0) {
        tr = document.createElement("tr");
        this.table.appendChild(tr);
      }

      const td = document.createElement("td");
      td.innerText = i - firstMonthDay + 2;
      td.dayNr = i - firstMonthDay + 2;
      td.classList.add("day");

      td.addEventListener("click", (e) => {
        const selectedDay = e.target.innerHTML;
        this.fillInput(selectedDay);
        this.hideCalendar();
      });

      tr.appendChild(td);
    }

    this.popupContainer.appendChild(this.table);
  }

  fillInput(day) {
    day = day < 10 ? "0" + day : day;
    let month = null;
    month =
      this.selectedMonth < 9
        ? "0" + (this.selectedMonth + 1)
        : this.selectedMonth + 1;
    this.input.value = `${this.selectedYear}/${month}/${day}`;
  }

  updateMonth(month) {
    this.selectedMonth = month;
    if (this.selectedMonth < 0) {
      this.selectedYear--;
      this.selectedMonth = 11;
    } else if (this.selectedMonth > 11) {
      this.selectedYear++;
      this.selectedMonth = 0;
    }
    this.monthContainer.innerHTML = `<h4>${this.months[this.selectedMonth]} ${
      this.selectedYear
    }</h4>`;

    this.populateTable(this.selectedMonth, this.selectedYear);
  }

  getMonth() {
    return this.months[this.selectedMonth];
  }

  getYear() {
    return this.selectedYear;
  }

  getDaysInMonth(month, year) {
    return new Date(year, month + 1, 0).getDate();
  }

  hideCalendar() {
    this.form.classList.remove("open");
  }

  setMainEventListener() {
    this.input.addEventListener("click", (e) => {
      this.form.classList.toggle("open");
      if (!this.form.classList.contains("open")) {
        this.hideCalendar();
      }
    });
    document.addEventListener("click", (event) => {
      if (!this.inputCalendar.contains(event.target)) {
        this.hideCalendar();
      }
    });
  }
}

// Handles conversion of days, months, and years
function convertDateFormat(valueDate) {
  let parts = valueDate.split("/");
  let month = parseInt(parts[1], 10);
  let day = parseInt(parts[2], 10);
  let formattedDate = parts[0] + "/" + month + "/" + day;
  return formattedDate;
}

// Search
function searchReservation(date,hidSELECTHAKSU,hidROOM,schedule,hidSELECTadult,chkpsn,minPrice,maxPrice,hiddispunit,serach) {
  const getDate = document.querySelector(date);

  const getNight = document.querySelector(`select[name=${hidSELECTHAKSU}]`);

  const getRoom = document.querySelector(`select[name=${hidROOM}]`);

  const getCheckSchedule = document.querySelector(schedule);

  const getAdult = document.querySelector(`select[name=${hidSELECTadult}]`);

  const getCheckChkpsn = document.querySelector(chkpsn);

  const getMinPrice = document.querySelector(`select[name=${minPrice}]`);

  const getMaxPrice = document.querySelector(`select[name=${maxPrice}]`);

  const getDispunit = document.querySelectorAll(`input[name=${hiddispunit}]`);

  const getSerach = document.querySelector(serach);

  // handle input date
  getDate.oninput = function () {
    getDate.value = "";
  };

  // handle check Schedule
  getCheckSchedule.addEventListener("change", function () {
    const getSelect = document.querySelectorAll(".accommodation_block select");
    const iconCalendar = document.querySelector("label.icon");
    if (getCheckSchedule.checked) {
      getDate.setAttribute("disabled", "");
      iconCalendar.classList.add("disabled");
      getSelect.forEach((select) => {
        select.setAttribute("disabled", "");
      });
    } else {
      getDate.removeAttribute("disabled");
      iconCalendar.classList.remove("disabled");
      getSelect.forEach((select) => {
        select.removeAttribute("disabled");
      });
    }
  });

  // handle selects color
  const selects = document.querySelectorAll("#form_reservation select");
  selects.forEach((select) => {
    select.addEventListener("change", function () {
      select.classList.add("active");
    });
  });

  // handle check Chkpsn
  getCheckChkpsn.addEventListener("change", function () {
    const getSelect = document.querySelector(".number_block select");
    if (getCheckChkpsn.checked) {
      getSelect.setAttribute("disabled", "");
    } else {
      getSelect.removeAttribute("disabled");
    }
  });

  // handle radio
  let valueDispunit = "";
  getDispunit.forEach((radio) => {
    radio.addEventListener("change", function () {
      if (radio.checked) {
        valueDispunit = radio.value;
      }
    });
  });

  // handle search
  getSerach.addEventListener("click", (e) => {
    let valueDate = getDate.value;
    const valueNight = getNight.value;
    const valueRoom = getRoom.value;
    const valueCheckSchedul = getCheckSchedule.value;
    const valueMinPrice = getMinPrice.value;
    const valueMaxPrice = getMaxPrice.value;
    const valueAdult = getAdult.value;
    const valueCheckChkpsn = getCheckChkpsn.value;

    console.log(valueDate);
    e.preventDefault();
    if (valueDate === "") {
      const currentDate = new Date();
      const year = currentDate.getFullYear();
      const month = currentDate.getMonth() + 1;
      const day = currentDate.getDate();
      const formattedDate = `${year}/${month}/${day + 1}`;
      valueDate = formattedDate;
    } else {
      let formattedDate = convertDateFormat(valueDate);
      valueDate = formattedDate;
    }

    let url = `https://asp.hotel-story.ne.jp/ver3d/planlist.asp?hcod1=81370&hcod2=001&hidmode=select&mode=seek&hidSELECTARRYMD=${valueDate}&hidSELECTHAKSU=${valueNight}&room=${valueRoom}&hidSELECTadult=${valueAdult}&hidSELECTchilda=0&hidSELECTchildb=0&hidSELECTchildc=0&hidSELECTchildd=0&hidSELECTchilde=0&hidSELECTminPrice=${valueMinPrice}&hidSELECTmaxPrice=${valueMaxPrice}&Dispunit=${valueDispunit}&chkymd=0&chkpsn=0`;

    if (getCheckSchedule.checked && getCheckChkpsn.checked === false) {
      url = `https://asp.hotel-story.ne.jp/ver3d/planlist.asp?hcod1=81370&hcod2=001&hidmode=select&mode=seek&hidSELECTadult=${valueAdult}&hidSELECTchilda=0&hidSELECTchildb=0&hidSELECTchildc=0&hidSELECTchildd=0&hidSELECTchilde=0&hidSELECTminPrice=${valueMinPrice}&hidSELECTmaxPrice=${valueMaxPrice}&Dispunit=${valueDispunit}&chkymd=${valueCheckSchedul}&chkpsn=0`;
    } else if (getCheckChkpsn.checked && getCheckSchedule.checked === false) {
      url = `https://asp.hotel-story.ne.jp/ver3d/planlist.asp?hcod1=81370&hcod2=001&hidmode=select&mode=seek&hidSELECTARRYMD=${valueDate}&hidSELECTHAKSU==${valueNight}&room=${valueRoom}&hidSELECTminPrice=${valueMinPrice}&hidSELECTmaxPrice=${valueMaxPrice}&Dispunit=${valueDispunit}&chkymd=0&chkpsn=${valueCheckChkpsn}`;
    } else if (getCheckChkpsn.checked && getCheckSchedule.checked) {
      url = `https://asp.hotel-story.ne.jp/ver3d/planlist.asp?hcod1=81370&hcod2=001&hidmode=select&mode=seek&hidSELECTminPrice=${valueMinPrice}&hidSELECTmaxPrice=${valueMaxPrice}&Dispunit=&chkymd=${valueDispunit}&chkpsn=${valueCheckChkpsn}`;
    }
    window.open(url, "_blank");
  });
}

// p_about conceptscroll
function conceptscroll() {
  var controller = new ScrollMagic.Controller();

  var headerScene01 = new ScrollMagic.Scene({
    triggerElement: "#about_present .ser1",
    offset: -350,
  })
    .setClassToggle(".present1", "is-active")
    .addTo(controller);

  var headerScene02 = new ScrollMagic.Scene({
    triggerElement: "#about_present .ser2",
    duration: "120%",
  })
    .setClassToggle(".present2", "is-active")
    .addTo(controller);

  var headerScene03 = new ScrollMagic.Scene({
    triggerElement: "#about_present .ser3",
    duration: "120%",
  })
    .setClassToggle(".present3", "is-active")
    .addTo(controller);

  var headerScene04 = new ScrollMagic.Scene({
    triggerElement: "#about_present .ser4",
  })
    .setClassToggle(".present4", "is-active")
    .addTo(controller);

  if ($(window).width() > 1250) {
    let scenes = [];
    let controller01 = new ScrollMagic.Controller({
      refreshInterval: 0,
    });

    $("#about_present .card").each(function () {
      let text = $(this).find(".inner");

      let tl = new TimelineLite();
      tl.to(
        text,
        2.5,
        {
          yPercent: -100,
          rotation: 0.01,
        },
        "start"
      );

      scenes.push(
        new ScrollMagic.Scene({
          triggerHook: "onEnter",
          triggerElement: $(this)[0],
          duration: $(window).height(),
          reverse: true,
        })
          .setTween(tl)
          .on("leave", function () {})
          .on("enter", function () {})
          .on("progress", function (e) {})
          .addTo(controller01)
      );
    });
  }
}

var tag = document.createElement("script");
tag.src = "https://www.youtube.com/iframe_api";
var player,
  firstScriptTag = document.getElementsByTagName("script")[0];
firstScriptTag.parentNode.insertBefore(tag, firstScriptTag);

function onYouTubeIframeAPIReady() {
  player = new YT.Player("player", {
    videoId: "JyYTRZoIR7g",
    playerVars: {
      playsinline: 1,
      autoplay: 1,
      fs: 0,
      rel: 0,
      controls: 0,
      modestbranding: 1,
      iv_load_policy: 3,
    },
    events: {
      onReady: onPlayerReady,
      onStateChange: onPlayerStateChange,
    },
  });
}

function onPlayerReady(e) {
  e.target.playVideo(), player.mute();
}

function onPlayerStateChange(event) {
  if (event.data == YT.PlayerState.ENDED) {
    event.target.playVideo();
  }
}

function scroll_text() {
  var controller = new ScrollMagic.Controller();
  var scroll_right = document.querySelector(".scroll_right");
  new ScrollMagic.Scene({
    triggerElement: scroll_right,
    triggerHook: "onEnter",
    duration: "100%",
  })
    .addTo(controller)
    .on("progress", function (e) {
      var progress = e.progress.toFixed(3);
      var translation = progress * 150;

      TweenMax.to(scroll_right, 1, {
        x: translation,
      });
    });

  var scroll_left = document.querySelector(".scroll_left");
  new ScrollMagic.Scene({
    triggerElement: scroll_left,
    triggerHook: "onEnter",
    duration: "100%",
  })
    .addTo(controller)
    .on("progress", function (e) {
      var progress = e.progress.toFixed(3);
      var translation = progress * -150;

      TweenMax.to(scroll_left, 1, {
        x: translation,
      });
    });
}

function disheEffect() {
  let illusts = gsap.utils.toArray(".is-intromove");
  
  illusts.forEach((illust) => {
    gsap.to(illust, {
      scrollTrigger: {
        trigger: illust,
        start: "top bottom",
        end: "bottom top",
        scrub: 2,
        ease: "linear",
      },
      y: -100,
    });
  });
}

function btnreservation() {
  if ($(window).width() < 577) {
    $(window).scroll(function () {
      if ($(this).scrollTop() > 300) {
        $('.btn_reservation').addClass('is-show');
      } else {
        $('.btn_reservation').removeClass('is-show');
      }
    });
  }
}