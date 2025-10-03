(function($) {
    'use strict'; 
    $(function() {
    
      //Impressions Chart
      if ($("#impressions-chart").length) {
          var impressionsChartCanvas = $("#impressions-chart").get(0).getContext("2d");
          var impressionChart = new Chart(impressionsChartCanvas, {
            type: 'line',
            data: {
              labels: ["Jan", "Feb", "Mar", "Apr", "May", "June", "July", "Aug", "Sept", "Oct", "Nov", "Dec"],
              datasets: [{
                  data: [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                  fill: false,
                  borderColor: [
                    '#ffffff'
                  ],
                  borderWidth: 1,
                  pointBorderColor: "#ffffff",
                  pointBorderWidth: 5,
                  pointRadius: [1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1],
                  label: "online"
                }
              ]
            },
            options: {
              responsive: true,
              maintainAspectRatio: true,
              layout: {
                padding: {
                  left: 0,
                  right: 10,
                  top: 0,
                  bottom: 0
                }
              },
              plugins: {
                filler: {
                  propagate: false
                }
              },
              scales: {
                xAxes: [{
                  ticks: {
                    display: false,
                    fontColor: "#6c7293"
                  },
                  gridLines: {
                  display: false,
                  drawBorder: false,
                    color: "rgba(101, 103, 119, 0.21)"
                  }
                }],
                yAxes: [{
                  ticks: {
                    display: false,
                    fontColor: "#6c7293",
                  },
                  gridLines: {
                    display: false,
                    drawBorder: false,
                    color: "rgba(101, 103, 119, 0.21)"
                  }
                }]
              },
              legend: {
                display: false
              },
              tooltips: {
                enabled: true
              },
              elements: {
                  line: {
                      tension: 0
                  }
              }
            }
          });
      }

    });
})(jQuery);



