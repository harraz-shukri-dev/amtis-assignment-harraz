<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Electricity Rate Calculator</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding-top: 2rem;
            padding-bottom: 2rem;
        }
        .card {
            border: none;
            box-shadow: 0 0.25rem 0.5rem rgba(0, 0, 0, 0.05);
            border-radius: 0.5rem;
            margin-bottom: 2rem;
        }
        .card-header {
            background-color: #fff;
            border-bottom: 1px solid rgba(0,0,0,0.05);
            padding: 1.5rem;
            border-top-left-radius: 0.5rem !important;
            border-top-right-radius: 0.5rem !important;
        }
        .card-body {
            padding: 1.5rem;
        }
        .result-box {
            background-color: #e9ecef;
            border-radius: 0.5rem;
            padding: 1rem;
            margin-bottom: 1rem;
            border-left: 4px solid #0d6efd;
        }
        .result-label {
            font-size: 0.875rem;
            color: #6c757d;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.25rem;
        }
        .result-value {
            font-size: 1.5rem;
            font-weight: 600;
            color: #212529;
            margin: 0;
        }
        #results-section {
            display: none;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h2 class="mb-4 text-center text-primary fw-bold">
                <i class="bi bi-lightning-charge-fill me-2"></i>Electricity Calculator
            </h2>
            
            <div class="card">
                <div class="card-body">
                    <form id="calculator-form">
                        <div class="mb-3">
                            <label for="voltage" class="form-label fw-semibold">Voltage (V)</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-plugin"></i></span>
                                <input type="number" step="any" min="0" class="form-control" id="voltage" name="voltage" placeholder="Enter voltage" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="current" class="form-label fw-semibold">Current (Ampere - A)</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-activity"></i></span>
                                <input type="number" step="any" min="0" class="form-control" id="current" name="current" placeholder="Enter current" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="rate" class="form-label fw-semibold">Current Rate (sen/kWh)</label>
                            <select class="form-select" id="rate" name="rate" data-placeholder="Select or enter rate" required>
                                <option value=""></option>
                                <option value="21.80">21.80 (1 - 200 kWh)</option>
                                <option value="33.40">33.40 (201 - 300 kWh)</option>
                                <option value="51.60">51.60 (301 - 600 kWh)</option>
                                <option value="54.60">54.60 (601 - 900 kWh)</option>
                                <option value="57.10">57.10 (901 kWh onwards)</option>
                            </select>
                            <div class="form-text">Select a standard TNB rate or type your own custom rate.</div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-calculator me-2"></i>Calculate
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div id="results-section">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="result-box border-primary">
                            <div class="result-label">Power</div>
                            <div class="result-value text-primary"><span id="power-output">0</span> kW</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="result-box border-success" style="border-left-color: #198754;">
                            <div class="result-label">Rate</div>
                            <div class="result-value text-success">RM <span id="rate-output">0.00</span></div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0"><i class="bi bi-table me-2"></i>24-Hour Projection</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="results-table" class="table table-striped table-hover w-100">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Hour</th>
                                        <th>Energy (kWh)</th>
                                        <th>Total (RM)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<footer class="mt-4 pb-4 text-center text-muted">
    <div class="container">
        <p class="mb-0">Developed by Harraz Shukri</p>
    </div>
</footer>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function() {
        $('#rate').select2({
            theme: 'bootstrap-5',
            width: '100%',
            tags: true,
            placeholder: "Select or type rate (e.g. 21.80)",
            allowClear: true,
            createTag: function (params) {
                var term = $.trim(params.term);
                if (term === '') { return null; }
                if (isNaN(term) || Number(term) < 0) { return null; }
                return { id: term, text: term + ' (Custom)', newTag: true };
            }
        });

        var table = $('#results-table').DataTable({
            searching: false,
            paging: true,
            info: true,
            lengthChange: false,
            pageLength: 12, // Show 12 hours at a time by default
            columns: [
                { data: 'id' },
                { data: 'hour' },
                { data: 'energy' },
                { data: 'total' }
            ]
        });

        // Handle form submission
        $('#calculator-form').on('submit', function(e) {
            e.preventDefault();

            var voltage = $('#voltage').val();
            var current = $('#current').val();
            var rate = $('#rate').val();

            // Client-side validation
            if (voltage < 0 || current < 0 || rate < 0 || rate === '') {
                Swal.fire({
                    icon: 'error',
                    title: 'Invalid Input',
                    text: 'Please enter valid non-negative numbers for all fields.',
                    confirmButtonColor: '#0d6efd'
                });
                return;
            }

            Swal.fire({
                title: 'Calculating...',
                html: 'Computing electricity consumption rates.',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.ajax({
                url: 'calculate.php',
                type: 'POST',
                dataType: 'json',
                data: {
                    voltage: voltage,
                    current: current,
                    rate: rate
                },
                success: function(response) {
                    Swal.close();

                    if (response.success) {
                        $('#power-output').text(response.data.power);
                        $('#rate-output').text(response.data.rate_rm);
                        
                        table.clear();
                        table.rows.add(response.data.hourly_data);
                        table.draw();

                        $('#results-section').fadeIn();

                        $('html, body').animate({
                            scrollTop: $("#results-section").offset().top - 20
                        }, 500);

                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Calculation Failed',
                            text: response.message || 'An error occurred during calculation.',
                            confirmButtonColor: '#0d6efd'
                        });
                    }
                },
                error: function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Network Error',
                        text: 'Could not connect to the server. Please try again.',
                        confirmButtonColor: '#0d6efd'
                    });
                }
            });
        });
    });
</script>

</body>
</html>
