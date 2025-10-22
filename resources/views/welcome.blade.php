<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>fandcoilfield</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<style>

</style>

<body>
    @include('layouts/header')
    <section class="banner">
        <h1>PIPES</h1>
    </section>
    {{--  filtro --}}
    <section class="filter-container">
        <h2>Choose Pipe Size, Weight, Grade And Connection To View Performance Data.</h2>

        <div class="unit-system">
            <span>Unit System</span>
            <label><input type="radio" name="unit" checked /> Metric</label>
            <label><input type="radio" name="unit" /> Imperial</label>
        </div>

        <div class="filter-grid">
            <div class="filter-item">
                <label>Outside Diameter</label>
                <select>
                    <option>Select</option>
                </select>
            </div>

            <div class="filter-item">
                <label>Wall Thickness (Weight)</label>
                <select>
                    <option>Select</option>
                </select>
            </div>

            <div class="filter-item">
                <label>Grade Yield Strength</label>
                <select>
                    <option>Select</option>
                </select>
            </div>

            <div class="filter-item">
                <label>Commercial Name</label>
                <select>
                    <option>Select</option>
                </select>
            </div>

            <div class="filter-item">
                <label>Connection</label>
                <select>
                    <option>Select</option>
                </select>
            </div>
        </div>

        <div class="restore">
            <a href="#">&#x21bb; Restore Filters</a>
        </div>
    </section>

    {{-- ficha técnica --}}
    <section id="connection-data-sheet">
  <div id="data-sheet" class="sheet-container">

    <div class="sheet-content">

      <!-- Columna izquierda -->
      <div class="sheet-left">
        <div class="left-header">
          <img src="{{ asset('assets/images/tpco.png') }}"  alt="TPCO Logo" class="tpco-logo">
           <img src="{{ asset('assets/images/tpco.webp') }}" alt="TPCO Logo" class="tpco-logo">

          <h3>CONNECTION DATA SHEET</h3>
          <div class="specs">
            <p><strong>OD:</strong> 48.26 mm</p>
            <p><strong>Weight:</strong> 5.44 kg/m</p>
            <p><strong>Grade:</strong> L80</p>
            <p><strong>Wall Th.:</strong> 5.08 mm</p>
          </div>
        </div>

        <div class="left-body">
          <h2>TP-JC</h2>
          <img src="{{ asset('assets/images/tp-jc.png') }}" alt="Connection Illustration" class="product-img">

          <div class="torque-values">
            <h3>Field Torque Values</h3>
            <p><strong>Make-Up Torque (Nm):</strong> 980 MIN / 1220 OPT / 1460 MAX</p>
            <p><strong>Shouldering Torque (Nm):</strong> 980 MAX</p>
          </div>
        </div>
      </div>

      <!-- Columna derecha -->
      <div class="sheet-right">
        <div class="printed">
          <p><strong>Printed on:</strong> 10/23/2025</p>
        </div>

        <div class="data-group">
          <h4>PIPE PROPERTIES</h4>
          <ul>
            <li><span>Nominal OD:</span> 48.26 mm</li>
            <li><span>Nominal Weight:</span> 5.44 kg/m</li>
            <li><span>Wall Thickness:</span> 5.08 mm</li>
            <li><span>Grade Type:</span> L80</li>
            <li><span>Nominal ID:</span> 38.10 mm</li>
            <li><span>Standard Drift:</span> 35.72 mm</li>
            <li><span>Tension Yield Strength:</span> 380 KN</li>
            <li><span>Internal Yield Pressure:</span> 101.6 MPa</li>
            <li><span>Collapse:</span> 104.0 MPa</li>
          </ul>
        </div>

        <div class="data-group">
          <h4>CONNECTION PROPERTIES</h4>
          <ul>
            <li><span>Connection Type:</span> API EU Modified</li>
            <li><span>Make-up Loss:</span> 55.00 mm</li>
            <li><span>Connection OD:</span> 58.00 mm</li>
            <li><span>Coupling Length:</span> 130.00 mm</li>
            <li><span>Tension Efficiency:</span> 93.1 %</li>
            <li><span>Internal Pressure Efficiency:</span> 100 %</li>
            <li><span>External Pressure Efficiency:</span> 100 %</li>
          </ul>
        </div>

        <div class="data-group">
          <h4>CONNECTION PERFORMANCES</h4>
          <ul>
            <li><span>Tensile Yield Strength:</span> 354 KN</li>
            <li><span>Internal Yield Pressure:</span> 101.6 MPa</li>
            <li><span>External Pressure Resistance:</span> 104.0 MPa</li>
          </ul>
        </div>

        <button id="downloadPDF">Download PDF</button>
      </div>
    </div>

    <footer class="sheet-footer">
      <h5>Notes:</h5>
      <p>(1) All data is for reference only and may change without notice; use at user’s risk.</p>
      <p>(2) For missing size, grade or connection info, check with TPCO representative.</p>
      <p>(3) For special requirements (drift, high collapse, bevel, clearance, etc.), contact TPCO.</p>
      <p>(4) TPCO can design custom products (NON-API sizes, poundage, grades).</p>
      <p>(5) Torques based on Best-O-Life 2000 dope.</p>
    </footer>
  </div>
</section>

<!-- Script para PDF -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
  const btn = document.getElementById("downloadPDF");
  btn.addEventListener("click", () => {
    const element = document.querySelector("#connection-data-sheet .sheet-container");
    btn.style.display = "none";

    html2pdf()
      .set({
        margin: [10, 10, 10, 10],
        filename: 'Connection_Data_Sheet.pdf',
        html2canvas: {
          scale: 2,
          useCORS: true,
          scrollY: 0,
          logging: true
        },
        jsPDF: {
          orientation: 'portrait',
          unit: 'mm',
          format: 'a4'
        }
      })
      .from(element)
      .save()
      .then(() => btn.style.display = "inline-block");
  });
});
</script>


</body>

</html>
