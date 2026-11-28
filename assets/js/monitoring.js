/**
 * Nasugbu Aquatica - Aquarium Monitoring Module (monitoring.js)
 * Real-time telemetry, Chart.js telemetry charts, sensor health, and alerts.
 */
(function () {
  'use strict';

  const AquaticaMonitoring = {
    chartInstance: null,
    pollTimer: null,
    isPolling: false,

    init: function () {
      this.initChart();
      this.initFormValidation();
      this.startPolling();
    },

    /**
     * Initialize Temperature trend line chart using Chart.js
     */
    initChart: function () {
      const canvas = document.getElementById('tempChart');
      if (!canvas || typeof Chart === 'undefined') return;

      // Check if a Chart instance is already bound to this canvas
      const existing = typeof Chart.getChart === 'function' ? Chart.getChart(canvas) : this.chartInstance;
      if (existing) {
        this.chartInstance = existing;
        return;
      }

      const ctx = canvas.getContext('2d');
      if (!ctx) return;

      // Extract existing PHP rendered data or defaults
      const labels = ['12:00 PM', '02:00 PM', '04:00 PM', '06:00 PM', '08:00 PM', '10:00 PM'];
      const defaultData = [26.8, 27.2, 28.1, 28.5, 29.0, 28.5];

      this.chartInstance = new Chart(ctx, {
        type: 'line',
        data: {
          labels: labels,
          datasets: [{
            label: 'Temperature (°C)',
            data: defaultData,
            borderColor: '#0ea5a8',
            backgroundColor: 'rgba(14, 165, 168, 0.12)',
            borderWidth: 3,
            tension: 0.35,
            fill: true,
            pointRadius: 4,
            pointHoverRadius: 6,
            pointBackgroundColor: '#0ea5a8'
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: { display: false },
            tooltip: {
              callbacks: {
                label: (ctx) => ' ' + ctx.parsed.y + ' °C'
              }
            }
          },
          scales: {
            y: {
              min: 20,
              max: 36,
              ticks: {
                callback: (v) => v + ' °C'
              },
              grid: { color: 'rgba(0,0,0,0.05)' }
            },
            x: {
              grid: { display: false }
            }
          }
        }
      });
    },

    /**
     * Start live telemetry polling interval
     */
    startPolling: function (intervalMs) {
      if (this.isPolling) return;
      this.isPolling = true;

      // Poll telemetry every 8 seconds if on monitoring dashboard
      const interval = intervalMs || 8000;
      this.pollTimer = setInterval(() => {
        this.fetchTelemetry();
      }, interval);
    },

    stopPolling: function () {
      if (this.pollTimer) {
        clearInterval(this.pollTimer);
        this.pollTimer = null;
      }
      this.isPolling = false;
    },

    /**
     * Fetch latest sensor telemetry from API
     */
    fetchTelemetry: function () {
      const endpoint = '../../api/monitoring/temperature_get.php';
      fetch(endpoint)
        .then((r) => {
          if (!r.ok) throw new Error('Sensor endpoint unreachable');
          return r.json();
        })
        .then((data) => {
          if (data && data.temperature) {
            this.updateKPIs(data);
          }
        })
        .catch(() => {
          // Silent fallback when running offline or testing
        });
    },

    /**
     * Update KPI display elements
     */
    updateKPIs: function (data) {
      const tempValEl = document.querySelector('.kpi-card:nth-child(1) .kpi-value');
      const tempLabelEl = document.querySelector('.kpi-card:nth-child(1) .kpi-label b');

      if (tempValEl && data.temperature) {
        const t = parseFloat(data.temperature);
        tempValEl.textContent = t.toFixed(1) + ' °C';

        if (tempLabelEl) {
          if (t > 30.0) {
            tempLabelEl.textContent = 'Attention: High';
            tempLabelEl.style.color = '#d97706';
          } else if (t < 24.0) {
            tempLabelEl.textContent = 'Attention: Low';
            tempLabelEl.style.color = '#d97706';
          } else {
            tempLabelEl.textContent = 'Optimal';
            tempLabelEl.style.color = '#059669';
          }
        }
      }
    },

    /**
     * Manual log temperature form validation
     */
    initFormValidation: function () {
      const form = document.querySelector('#addReadingModal form');
      if (!form) return;

      form.addEventListener('submit', (e) => {
        const tempInput = form.querySelector('input[name="temperature"]');
        if (tempInput) {
          const val = parseFloat(tempInput.value);
          if (isNaN(val) || val < 10 || val > 45) {
            e.preventDefault();
            alert('Please enter a realistic water temperature between 10.0°C and 45.0°C.');
            tempInput.focus();
          }
        }
      });
    }
  };

  window.AquaticaMonitoring = AquaticaMonitoring;

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => AquaticaMonitoring.init());
  } else {
    AquaticaMonitoring.init();
  }
})();

