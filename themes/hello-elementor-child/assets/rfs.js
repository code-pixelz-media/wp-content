jQuery(document).ready(function ($) {
  let $menu = $("nav.elementor-nav-menu--dropdown");
  let isOpen = false;

  // Menu toggle
  $(".elementor-menu-toggle").on("click", function (e) {
    e.stopPropagation();

    if (!isOpen) {
      $menu.addClass("active");
      isOpen = true;
    } else {
      $menu.removeClass("active");
      isOpen = false;
    }
  });

  // REMOVING COMMA
  $(".posted_in").html(function (index, html) {
    return html.replace(/,\s*/g, " ");
  });

  // SLIDER SINGLE COURSE
  $(".rfs-main-slider").slick({
    slidesToShow: 1,
    slidesToScroll: 1,
    arrows: false,
    asNavFor: ".rfs-thumb-slider",
    fade: true,
  });
  $(".rfs-thumb-slider").slick({
    slidesToShow: 4,
    slidesToScroll: 1,
    arrows: false,
    asNavFor: ".rfs-main-slider",
    focusOnSelect: true,
    centerMode: true,
  });

  // WRAPPING IN ONE DIV
  const enrollDiv = $(".wdm-enroll-me-div");
  const unlimitedDiv = $(".ldgr-unlimited-member-options");

  // Wrap both in a new parent div
  enrollDiv
    .add(unlimitedDiv)
    .wrapAll('<div class="rfs-group-enrollment-options"></div>');

  //SCROLLING EFFECTS
  $(window).on("scroll", function () {
    if ($(this).scrollTop() > 10) {
      $(".elementor-location-header .elementor-sticky--effects").addClass(
        "scrolled"
      );
    } else {
      $(".elementor-location-header .elementor-sticky--effects").removeClass(
        "scrolled"
      );
    }
  });

  //REVIEW SLIDER
  $(".rfs-course-review-wrapper").slick({
    dots: true,
    arrows: true,
    infinite: true,
    speed: 500,
    slidesToShow: 3,
    slidesToScroll: 1,
    autoplay: true,
    autoplaySpeed: 3000, // 3s delay
    adaptiveHeight: true, // adjust height per slide
    responsive: [
      {
        breakpoint: 1024,
        settings: {
          slidesToShow: 2,
          slidesToScroll: 1,
        },
      },
      {
        breakpoint: 768,
        settings: {
          slidesToShow: 1,
          slidesToScroll: 1,
        },
      },
    ],
  });

  //AUTHOR BOX
  var $authorBox = $(".rfs-author-box");
  var $dropdown = $("#rfs-profile-menu-dropdown");

  // Toggle dropdown on click
  $authorBox.on("click", function (e) {
    e.stopPropagation();
    $dropdown.toggleClass("active");
  });

  // Close when clicking outside
  $(document).on("click", function (e) {
    if (
      !$authorBox.is(e.target) &&
      $authorBox.has(e.target).length === 0 &&
      !$dropdown.is(e.target) &&
      $dropdown.has(e.target).length === 0
    ) {
      $dropdown.removeClass("active");
    }
  });

  // sunder code starts
  $("#group_email_content_form").on("submit", function (e) {
    e.preventDefault();

    var editorContent = tinymce.get("group_email_content").getContent();

    // let content = $("#group_email_content").val();
    let groupId = $("#cpm_group_id").val();

    if (groupId == "") {
      alert("Missing group id. Please try again.");
      return;
    }

    if (editorContent == "") {
      alert("Please enter content");
      return;
    }

    // Show loader and disable buttons
    $(".rfs-email-loader").removeClass("hide");
    $("#group_email_send").prop("disabled", true).text("Saving...");
    $(".custom-email-cancel").prop("disabled", true);

    $.ajax({
      url: rfs_ajax.ajax_url,
      type: "POST",
      data: {
        action: "rfs_save_group_email_content",
        content: editorContent,
        group_id: groupId,
      },
      success: function (response) {
        // Hide loader and re-enable buttons
        $(".rfs-email-loader").addClass("hide");
        $("#group_email_send").prop("disabled", false).text("Save");
        $(".custom-email-cancel").prop("disabled", false);

        if (response.success) {
          $(".success-message").text(response.data);

          setTimeout(() => {
            $(".success-message").text("");
            // Close the popup after successful save
            $("#ldgr-custom-email-popup").removeClass("show");
          }, 2000);
        } else {
          // Show error message if response contains error
          $(".success-message")
            .css("color", "red")
            .text(response.data || "An error occurred while saving.");
          setTimeout(() => {
            $(".success-message").text("").css("color", "green");
          }, 3000);
        }
      },
      error: function (xhr, status, error) {
        // Hide loader and re-enable buttons
        $(".rfs-email-loader").addClass("hide");
        $("#group_email_send").prop("disabled", false).text("Save");
        $(".custom-email-cancel").prop("disabled", false);

        // Show error message
        $(".success-message")
          .css("color", "red")
          .text("Error: " + error);
        setTimeout(() => {
          $(".success-message").text("").css("color", "green");
        }, 3000);
      },
    });
  });

  // Custom Email Popup functionality
  $("#add-custom-email-btn").on("click", function (e) {
    e.preventDefault();
    $("#ldgr-custom-email-popup").addClass("show");
  });

  // Close popup when clicking the close icon
  $("#ldgr-custom-email-popup .ldgr-icon-Close").on("click", function () {
    $("#ldgr-custom-email-popup").removeClass("show");
  });

  // Close popup when clicking cancel button
  $(".custom-email-cancel").on("click", function () {
    $("#ldgr-custom-email-popup").removeClass("show");
  });

  // Close popup when clicking outside the popup content
  $("#ldgr-custom-email-popup").on("click", function (e) {
    if ($(e.target).is("#ldgr-custom-email-popup")) {
      $("#ldgr-custom-email-popup").removeClass("show");
    }
  });

  // Code for generating pie chart in group report tab starts here
  localStorage.setItem("pie_chart_tab_id", "");

  $(document).on("click", "#wdm_groups_tab li", function (e) {
    var tab_id = $(this).attr("data-tab");
    if (tab_id === "tab-2") {
      let tab_data = localStorage.getItem("pie_chart_tab_id");
      if (tab_data !== "tab-2") {
        localStorage.setItem("pie_chart_tab_id", tab_id);
        $("#wdm_ldgr_show_report").click();
      }
    }
  });

  $(document).on("click", "#wdm_ldgr_show_report", function (e) {
    e.preventDefault();
    const course_id = $("#wdm_ldgr_course_id").val();
    const group_id = ajax_object.group_id;
    if (course_id && group_id) {
      generatePieChart(course_id, group_id);
    } else {
      alert("Missing course or group ID.");
    }
  });

  function generatePieChart(course_id, group_id) {
    // make an ajax call to fetch the report
    $.ajax({
      url: ajax_object.ajax_url,
      type: "POST",
      data: {
        action: "wdm_fetch_group_report",
        course_id: course_id,
        group_id: group_id,
      },
      // beforeSend: function () {
      //   $(".ldgr-black-screen").css("display", "flex");
      // },
      success: function (response) {
        console.log("response", response);
        if (response.success) {
          const data = response.data;

          // Inject or reset the canvas
          $("#wdm_ldgr_group_pie_chart").html(
            '<canvas id="courseStatusChart"></canvas>'
          );
          // check if canvas is supported

          // Draw chart
          const ctx = document
            .getElementById("courseStatusChart")
            .getContext("2d");
          new Chart(ctx, {
            type: "pie",
            data: {
              labels: ["Completed", "In Progress", "Not Started"],
              datasets: [
                {
                  data: [data.completed, data.in_progress, data.not_started],
                  backgroundColor: ["#4CAF50", "#FF9800", "#F44336"], // green, orange, red
                },
              ],
            },
            options: {
              responsive: true,
              plugins: {
                legend: {
                  position: "bottom",
                },
              },
            },
          });
        } else {
          alert(response.data || "Failed to fetch report. Please try again.");
        }
      },
      complete: function () {
        // $(".ldgr-black-screen").css("display", "none");
      },
      error: function (xhr, status, error) {
        alert("Error: " + error);
        // $(".ldgr-black-screen").css("display", "none");
      },
    });
  }
  // Code for generating pie chart in group report tab starts here

  // sunder code ends

  // Course Report Download functionality
  $(document).on("click", ".download-user-report", function (e) {
    e.preventDefault();

    var $button = $(this);
    var groupId = $button.data("group_id");

    if (!groupId) {
      alert("Group ID not found. Please try again.");
      return;
    }

    // Show loading state
    var originalText = $button.text();
    $button.text("Generating Report...").prop("disabled", true);

    $.ajax({
      url: rfs_ajax.ajax_url,
      type: "POST",
      data: {
        action: "rfs_download_group_course_report",
        group_id: groupId,
        nonce: rfs_ajax.nonce,
      },
      success: function (response) {
        if (response.success) {
          // Create download link
          var link = document.createElement("a");
          link.href =
            "data:text/csv;charset=utf-8," +
            encodeURIComponent(response.data.csv);
          link.download = response.data.filename;
          document.body.appendChild(link);
          link.click();
          document.body.removeChild(link);
        } else {
          alert("Error: " + (response.data || "Failed to generate report"));
        }
      },
      error: function (xhr, status, error) {
        alert("Error generating report: " + error);
      },
      complete: function () {
        // Restore button state
        $button.text(originalText).prop("disabled", false);
      },
    });
  });

  /**
   * Wait until Elementor and Swiper are ready
   */
  function waitForSwiperAndElementor(callback) {
    if (
      typeof Swiper !== "undefined" &&
      typeof elementorFrontend !== "undefined"
    ) {
      callback();
    } else {
      setTimeout(function () {
        waitForSwiperAndElementor(callback);
      }, 200); // Retry every 200ms
    }
  }
});
