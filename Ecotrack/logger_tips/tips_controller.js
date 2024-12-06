$(document).ready(function () {
    $(".tip-container").hide().fadeIn(1000);

    $(".tip-container").hover(
        function () {
            const moreInfoContainer = $(".more_information_container");
            moreInfoContainer.css("display", "block");
            var output = '';
            output += '<p id="more_info">Need more information? We\'ve got you covered:</p>';
            output += '<a href="https://climateactionaccelerator.org/solutions/maintain-and-keep-vehicles-longer/">Maintain and Keep Vehicles Longer: Climate Action Accelerator</a>';
            output += '<br>';
            output += '<a href="https://ieeexplore.ieee.org/abstract/document/6553994">CO2 emissions reduction from proper vehicle maintenance and management system: Institute of Electrical and Electronics Engineers</a>';
            $(".more_information_container").html(output); // Add the content
        },
        function () {
            $(".more_information_container").html(''); // Clear the content
        }
    );
});