var tipsToUpload = [];

class Tip {
    constructor(tip, description, link1, link2){
        this.tip = tip;
        this.desc = description;
        this.link1 = link1;
        this.link2 = link2;
    }
}

$(document).ready(function () {

    $.ajax({
        type: "get",
        url: "allTips.js",
        dataType: "json",
    })
    .then(function(responseData) {
        console.log("First AJAX response:", responseData);
    
        var allTipsData = responseData.allTips;
        for (var i = 0; i < badSubjects.length; i++) {
            // Find the object matching the current bad subject
            var badSubjectObj = allTipsData.find(function(item) {
                return item.subject === badSubjects[i];
            });
    
            if (badSubjectObj) {
                var tip = badSubjectObj['tip'];
                var desc = badSubjectObj['description'];
                var link1 = badSubjectObj['links'][0];
                var link2 = badSubjectObj['links'][1];
    
                console.log("Tip:", tip);
                console.log("Description:", desc);
                console.log("Links:", link1, link2);

                const t100 = new Tip(tip, desc, link1, link2);
                tipsToUpload.push(t100);

            } else {
                console.log("No match found for subject:", badSubjects[i]);
            }
        }

        if(tipsToUpload.length > 0){
            for(var i = 0; i < tipsToUpload.length; i++){
                var tipOutput = '';
                tipOutput += "<div class=\"tip-container-" + (i+1) + "\">";
                tipOutput += "<h1></h1>";
                tipOutput += "<h2>" + tipsToUpload[i].tip + "</h2>";
                tipOutput += "<p>" + tipsToUpload[i].desc + "</p>";
                tipOutput += "<br>";
                // tipOutput += "<div class=\"image\">";
                // tipOutput += "<img src = \"" + tipsToUpload[i].img + "\" width=\"400\" height=\"300\">";
                // tipOutput += "</div>";
                tipOutput += "<div class=\"more_information_container\"></div>";
                tipOutput += "</div>";
                $(".total-tip-container").append(tipOutput);
            }
        }

    });
    

    // $(".tip-container").hide().fadeIn(1000);
    $(".tip-container-1").hide().fadeIn(1000);
    $(".tip-container-2").hide().fadeIn(1000);
    $(".tip-container-3").hide().fadeIn(1000);

    // $(".tip-container").hover(
    //     function () {
    //         const moreInfoContainer = $(".more_information_container");
    //         moreInfoContainer.css("display", "block");
    //         var output = '';
    //         output += '<p id="more_info">Need more information? We\'ve got you covered:</p>';
    //         output += '<a href="https://climateactionaccelerator.org/solutions/maintain-and-keep-vehicles-longer/">Maintain and Keep Vehicles Longer: Climate Action Accelerator</a>';
    //         output += '<br>';
    //         output += '<a href="https://ieeexplore.ieee.org/abstract/document/6553994">CO2 emissions reduction from proper vehicle maintenance and management system: Institute of Electrical and Electronics Engineers</a>';
    //         $(".more_information_container").html(output); // Add the content
    //     },
    //     function () {
    //         $(".more_information_container").html(''); // Clear the content
    //     }
    // );

    $(".tip-container-1").hover(
        function () {
            const moreInfoContainer = $(".more_information_container");
            moreInfoContainer.css("display", "block");
            var output = '';
            var link100 = tipsToUpload[0].link1;
            var link200 = tipsToUpload[0].link2;
            output += '<p id="more_info">Need more information? We\'ve got you covered:</p>';
            output += '<a href="' + link100 + '">Discover more details in this first link!</a>';
            output += '<br>';
            output += '<a href="' + link200 + '">Still curious? Find out more in this second link!</a>';
            $(".more_information_container").html(output); // Add the content
        },
        function () {
            $(".more_information_container").html(''); // Clear the content
        }
    );

    $(".tip-container-2").hover(
        function () {
            const moreInfoContainer = $(".more_information_container");
            moreInfoContainer.css("display", "block");
            var output = '';
            var link100 = tipsToUpload[1].link1;
            var link200 = tipsToUpload[1].link2;
            output += '<p id="more_info">Need more information? We\'ve got you covered:</p>';
            output += '<a href="' + link100 + '">Discover more details in this first link!</a>';
            output += '<br>';
            output += '<a href="' + link200 + '">Still curious? Find out more in this second link!</a>';
            $(".more_information_container").html(output); // Add the content
        },
        function () {
            $(".more_information_container").html(''); // Clear the content
        }
    );

    $(".tip-container-3").hover(
        function () {
            const moreInfoContainer = $(".more_information_container");
            moreInfoContainer.css("display", "block");
            var output = '';
            var link100 = tipsToUpload[2].link1;
            var link200 = tipsToUpload[2].link2;
            output += '<p id="more_info">Need more information? We\'ve got you covered:</p>';
            output += '<a href="' + link100 + '">Discover more details in this first link!</a>';
            output += '<br>';
            output += '<a href="' + link200 + '">Still curious? Find out more in this second link!</a>';
            $(".more_information_container").html(output); // Add the content
        },
        function () {
            $(".more_information_container").html(''); // Clear the content
        }
    );

});