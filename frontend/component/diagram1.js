const data = {
    labels: ['  Lundi', 'Mardi', 'Mercredi', 'Jeudi','Vendredi','Samedi','Dimanche'],
    datasets: [
      {
        label: 'Prévisions',
        data: [80, 70, 90, 95, 85, 75, 60],
        backgroundColor: 'rgba(13, 110, 253, 0.7)', // Bleu
        borderColor: '#0d6efd',
        borderWidth: 2
      },
      {
        label: 'Ventes réelles',
        data: [86, 67, 91, 100, 80, 70, 70],
        backgroundColor: 'rgba(4, 114, 122, 0.7)',
        borderColor: '#198754',
        borderWidth: 2
      }
    ]
  };

  const options = {
    responsive: true,
    plugins: {
      title: {
        display: true,
        text: 'Évolution mensuelle des ventes',
        font: { size: 18, weight: 'bold' },
        color: '#333'
      },
      legend: {
        position: 'bottom',
        labels: { font: { size: 14 } }
      },
      tooltip: {
        backgroundColor: '#000',
        titleFont: { size: 14, weight: 'bold' },
        bodyFont: { size: 12 }
      }
    },
    scales: {
      x: {
        grid: { display: false },
        ticks: { font: { size: 13 } }
      },
      y: {
        beginAtZero: true,
        ticks: { stepSize: 20 }
      }
    }
  };

  new Chart(document.getElementById('myDiagram'), {
    type: 'bar', // essaie aussi 'line' pour voir l'évolution !
    data: data,
    options: options
  });
  const ctx = document.getElementById('donutChart').getContext('2d');
  new Chart(ctx, {
    type: 'doughnut',
    data: {
      labels: ['Produit A', 'Produit B', 'Produit C', 'produit D', 'prodruit E'],
      datasets: [{
        label: 'Ventes',
        data: [300, 150, 100, 80, 50],
        backgroundColor: ['#0d6efd', '#198754', '#ffc107', '#dc3455', '#6f42c1'],
        borderWidth: 2
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          position: 'bottom'
        }
      }
    }
  });
  const canvas = document.getElementById('spiralChart');
const ctx2 = canvas.getContext('2d');

function drawArc(cx, cy, r, startAngle, endAngle, color) {
  ctx2.beginPath();
  ctx2.arc(cx, cy, r, startAngle, endAngle);
  ctx2.strokeStyle = color;
  ctx2.lineWidth = 20;
  ctx2.stroke();
}

// Premier cercle : moitié colorié
drawArc(200, 200, 100, 0, 2 * Math.PI, "#0d6efd");     // bleu
drawArc(200, 200, 100, 2 * Math.PI / 5, 2*Math.PI/1.5, "#e0e0e0"); // gris

// Deuxième cercle : 1/3 colorié
drawArc(200, 200, 70, 0, 2 * Math.PI, "#198754"); // vert
drawArc(200, 200, 70, 2 * Math.PI / 5, 2 * Math.PI/1.5, "#e0e0e0")

drawArc(200, 200, 130, 0, 2 * Math.PI, "#1E3A8A");     // bleu
drawArc(200, 200, 130, 2 * Math.PI / 5, 2*Math.PI/1.5, "#e0e0e0"); // gris

const labels = [];
  const sineData = [];
  const cosineData = [];

  for (let x = 0; x <= 360; x += 10) {
    labels.push(x);
    sineData.push(Math.sin(x * Math.PI / 180)); // sin(x)
    cosineData.push(Math.cos(x * Math.PI / 180)); // cos(x)
  }

  const ctx3 = document.getElementById("sineChart").getContext("2d");
  new Chart(ctx3, {
    type: "line",
    data: {
      labels: labels,
      datasets: [
        {
          label: "Payement envoye",
          data: sineData,
          borderColor: "#0d6efd",
          borderWidth: 2,
          fill: false
        },
        {
          label: "payement envoye par session",
          data: cosineData,
          borderColor: "#dc3545",
          borderWidth: 2,
          borderDash: [6, 6], // pointillé
          fill: false
        }
      ]
    },
    options: {
      responsive: true,
      plugins: {
        legend: {
          position: "bottom"
        }
      },
      scales: {
        x: {
          title: {
            display: true,
            text: "Angle (°)"
          }
        },
        y: {
          title: {
            display: true,
            text: "Valeur"
          }
        }
      }
    }
  });