function genChart(yValues) {
    var barColors = [
        "#3173fa",
        "#ff4655",
    ];
    new Chart("circleChart", {
    type: "doughnut",
    data: {
       datasets: [{
          backgroundColor: barColors,
          data: yValues
       }]
    },
    options: {
       title: {
          display: true,
          text: ""
       }
    }
    });
 }