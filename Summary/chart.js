fetch("get_data.php")
  .then(res => res.json())
  .then(data => buildCharts(data))
  .catch(err => console.error(err));

function buildCharts(data) {

  let weatherCounts = {};
  let trafficCounts = {};
  let visibilityCounts = {};
  let roadCounts = {};

  data.forEach(item => {
    weatherCounts[item.weather] =
      (weatherCounts[item.weather] || 0) + 1;

    trafficCounts[item.traffic] =
      (trafficCounts[item.traffic] || 0) + 1;

    visibilityCounts[item.visibility] =
      (visibilityCounts[item.visibility] || 0) + 1;

    roadCounts[item.road] =
      (roadCounts[item.road] || 0) + 1;
  });

  makeChart("weatherChart", weatherCounts);
  makeChart("trafficChart", trafficCounts);
  makeChart("visibilityChart", visibilityCounts);
  makeChart("roadChart", roadCounts);
}

function makeChart(canvasId, dataObj) {

  const labels = Object.keys(dataObj);
  const values = Object.values(dataObj);

  const colors = [
    "#ff4d79", // pink
    "#ff6b91", // light pink
    "#c084fc", // violet
    "#60a5fa", // soft blue
    "#4ade80", // green
    "#facc15", // yellow
    "#fb7185"  // rose
  ];

  new Chart(document.getElementById(canvasId), {
    type: "pie",
    data: {
      labels: labels,
      datasets: [{
        data: values,
        backgroundColor: colors.slice(0, labels.length),
        borderColor: "#1b1b1b",
        borderWidth: 2
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: {
          position: "top",
          labels: {
            color: "#f1f1f1",
            font: {
              size: 12
            }
          }
        }
      }
    }
  });
}
