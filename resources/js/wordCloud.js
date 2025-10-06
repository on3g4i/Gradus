import { data } from "jquery";

//Fetch para a API, para me retornar os dados em JSON
fetch('http://127.0.0.1:8000/api/wordCloud')
   .then(res => res.json())
   .then(data => {
      const labels = Object.keys(data);
      const values = Object.values(data);

      if (document.getElementById('charto')) {
         new Chart(document.getElementById('charto'), {
            type: 'bar',
            data: {
               labels: labels,
               datasets: [{
                  label: 'Quantidade de TCCs',
                  data: values,
                  backgroundColor: '#6875F5',
                  borderColor: '#000',
                  borderWidth: 1,
                  borderRadius: 6
               }]
            },
            options: {
               responsive: true,
               scales: {
                  y: {
                     beginAtZero: true,
                     ticks: {
                        color: '#fff'
                     },
                     grid: {
                        color: 'rgba(255,255,255,0.1)'
                     }
                  },
                  x: {
                     ticks: {
                        color: '#fff'
                     },
                     grid: {
                        color: 'rgba(255,255,255,0.1)'
                     }
                  }
               },
               plugins: {
                  legend: {
                     labels: { color: '#fff' }
                  }
               }
            }
         })
      }
      //Criacao do Chart

   })