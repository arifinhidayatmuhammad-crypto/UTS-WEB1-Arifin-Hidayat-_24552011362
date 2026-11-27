</div> <!-- End Main Wrapper -->

  <script>
    const ctx = document.getElementById('patientDonutChart');
    if (ctx) {
      new Chart(ctx, {
        type: 'doughnut',
        data: {
          labels: ['Dengue', 'Malaria', 'Typhoid', 'Cold'],
          datasets: [{
            data: [22, 20, 15, 18],
            backgroundColor: ['#f97316', '#84cc16', '#38bdf8', '#7c3aed'],
            borderWidth: 3,
            borderColor: '#ffffff',
            borderRadius: 6
          }]
        },
        options: {
          cutout: '68%',
          plugins: { legend: { display: false } }
        }
      });
    }
  </script>
</body>
</html>