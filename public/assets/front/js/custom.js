 // your custome placeholder goes here!
    var ph = "Search for style",
    searchBar = $("#search"),
    // placeholder loop counter
    phCount = 0;

    // function to return random number between
    // with min/max range
    function randDelay(min, max) {
        return Math.floor(Math.random() * (max - min + 1) + min);
    }

    // function to print placeholder text in a
    // 'typing' effect
    function printLetter(string, el) {
        // split string into character seperated array
        var arr = string.split(""),
            input = el,
            // store full placeholder
            origString = string,
            // get current placeholder value
            curPlace = $(input).attr("placeholder"),
            // append next letter to current placeholder
            placeholder = curPlace + arr[phCount];

        setTimeout(function () {
            // print placeholder text
            $(input).attr("placeholder", placeholder);
            // increase loop count
            phCount++;
            // run loop until placeholder is fully printed
            if (phCount < arr.length) {
                printLetter(origString, input);
            }
            // use random speed to simulate
            // 'human' typing
        }, randDelay(50, 90));
    }

    // function to init animation
    function placeholder() {
        $(searchBar).attr("placeholder", "");
        printLetter(ph, searchBar);
    }

    placeholder();
    $(".submit").click(function (e) {
        phCount = 0;
        e.preventDefault();
        placeholder();
    });

    $(".submit").on("click", function () {
        $(this).toggleClass("active"), $(".search").toggleClass("active");
    });

    $(document).ready(function () {
        $("#banner-slider").owlCarousel({
            loop: true,
            margin: 10,
            nav: true,
            autoplay: true,
            autoplayTimeout: 3000,
            autoplayHoverPause: true,
            items: 1,
        });
    });
    $(document).ready(function () {
    $("#banneroffer-slider").owlCarousel({
        loop: true,
        margin: 10,
        nav: true,
        autoplay: true,
        autoplayTimeout: 3000,
        autoplayHoverPause: true,
        items: 1,
    });
});
        
    $(document).ready(function () {
        $("#women-seller-slider").owlCarousel({
            loop: true, // Infinite loop
            margin: 10, // Margin between items
            nav: true, // Enable previous/next buttons
            autoplay: true, // Enable auto-slide
            autoplayTimeout: 3000, // Set slide interval (in milliseconds)
            autoplayHoverPause: true, // Pause on hover
            responsive: {
                0: {
                    items: 1, // For small screens
                },
                600: {
                    items: 1, // For medium screens
                },
                1000: {
                    items: 4, // For large screens
                },
            },
        });
    });
       
    $(document).ready(function () {
        $("#best-men-seller").owlCarousel({
            loop: true, // Infinite loop
            margin: 10, // Margin between items
            nav: true, // Enable previous/next buttons
            autoplay: true, // Enable auto-slide
            autoplayTimeout: 3000, // Set slide interval (in milliseconds)
            autoplayHoverPause: true, // Pause on hover
            responsive: {
                0: {
                    items: 1, // For small screens
                },
                600: {
                    items: 1, // For medium screens
                },
                1000: {
                    items: 4, // For large screens
                },
            },
        });
    });
      
    $(document).ready(function () {
        $("#shop-by-categories").owlCarousel({
            loop: true, // Infinite loop
            margin: 10, // Margin between items
            nav: true, // Enable previous/next buttons
            autoplay: false, // Enable auto-slide
            autoplayTimeout: 3000, // Set slide interval (in milliseconds)
            autoplayHoverPause: true, // Pause on hover
            responsive: {
                0: {
                    items: 1, // For small screens
                },
                600: {
                    items: 1, // For medium screens
                },
                1000: {
                    items: 3, // For large screens
                },
            },
        });
    });
        
    $(document).ready(function () {
        $("#testimonials").owlCarousel({
            loop: true, // Infinite loop
            margin: 10, // Margin between items
            nav: true, // Enable previous/next buttons
            autoplay: true, // Enable auto-slide
            autoplayTimeout: 3000, // Set slide interval (in milliseconds)
            autoplayHoverPause: true, // Pause on hover
            responsive: {
                0: {
                    items: 1, // For small screens
                },
                600: {
                    items: 1, // For medium screens
                },
                1000: {
                    items: 4, // For large screens
                },
            },
        });
    });
        
    $(document).ready(function () {
        $("#productListing").owlCarousel({
            loop: true, // Infinite loop
            margin: 10, // Margin between items
            nav: true, // Enable previous/next buttons
            autoplay: true, // Enable auto-slide
            autoplayTimeout: 3000, // Set slide interval (in milliseconds)
            autoplayHoverPause: true, // Pause on hover
            responsive: {
                0: {
                    items: 1, // For small screens
                },
                600: {
                    items: 1, // For medium screens
                },
                1000: {
                    items: 4, // For large screens
                },
            },
        });
    });

    $("#our_store").owlCarousel({
            loop: true,
            margin: 10,
            nav: true,
            autoplay: true,
            autoplayTimeout: 2000,
            autoplayHoverPause: true,
            responsive: {
                0: { items: 1 },
                600: { items: 1 },
                1000: { items: 3 }
            }
    });

    $(document).ready(function () {
        $("#blogs").owlCarousel({
            loop: true, // Infinite loop
            margin: 10, // Margin between items
            nav: true, // Enable previous/next buttons
            autoplay: true, // Enable auto-slide
            autoplayTimeout: 3000, // Set slide interval (in milliseconds)
            autoplayHoverPause: true, // Pause on hover
            responsive: {
                0: {
                    items: 1, // For small screens
                },
                600: {
                    items: 1, // For medium screens
                },
                1000: {
                    items: 1, // For large screens
                },
            },
        });
       
        $(".sign-in").click(function () {
            $(".signup-in-sec").addClass("intro");
        });
    
        $(".sign-in").click(function () {
            $(".sign-in-sec").addClass("hide-sign");
        });
    
        $(".sign-in-btn").click(function () {
            $(".signup-in-sec").removeClass("intro");
        });
    
        $(".sign-in-btn").click(function () {
            $(".sign-in-sec").removeClass("hide-sign");
        });
    
        $(".four-grid").click(function () {
            $(".side-filter-box").toggleClass("filter-box-show");
        });
    
        $(".two-two-grid").click(function () {
            $(".product-sec.women-seller.women-seller-slider .row > div").each(function () {
                if ($(this).hasClass("col-md-3")) {
                    $(this).removeClass("col-md-3").addClass("col-md-6");
                } else if ($(this).hasClass("col-md-6")) {
                    $(this).removeClass("col-md-6").addClass("col-md-3");
                }
            });
        });

        $(".three-three-grid").click(function () {
            $(".product-sec.women-seller.women-seller-slider .row > div").each(function () {
                if ($(this).hasClass("col-md-3")) {
                    $(this).removeClass("col-md-3").addClass("col-md-4");
                } else if ($(this).hasClass("col-md-6")) {
                    $(this).removeClass("col-md-6").addClass("col-md-4");
                }else if ($(this).hasClass("col-md-4")) {
                    $(this).removeClass("col-md-4").addClass("col-md-3");
                }
            });
        });


        $('#sort_by').change(function () {
            let sortValue = $(this).val();
    
            $.ajax({
                url: '/product/product-sort-filter', // Replace with your route
                type: 'GET',
                data: {
                    sort_by: sortValue
                },
                success: function (response) {
                    // Replace product list section with filtered results
                    $('#product_list').html(response.html);
                }
            });
        });
    });
        
