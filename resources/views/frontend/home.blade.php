<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>BUET Dept. of MME | Report Verification</title>




    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #e7ebf1;
        }
        .header-bar {
            background: #ffffff;
            padding: 12px 0;
            border-bottom: 1px solid #ddd;
        }
        .verify-box {
            background: #3b3b3c;
            color: #fff;
            border-radius: 5px;
            padding-bottom: 40px;
        }
        .verify-header {
            background: #7c1717;
            padding: 15px;
            font-size: 20px;
            font-weight: 600;
        }
        .success-box {
            background: #def3d8;
            color: #43723d;
            padding: 15px;
            border-radius: 5px;
        }
        input.form-control {
            height: 48px;
        }

        .main-footer {
            margin-top: 30px;
            margin-bottom: 30px
        }

        .main-footer,.main-footer p {
            color: #1a2b3b
        }
    </style>
</head>
<body>

<!-- Header -->
<div class="header-bar">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="gap-3 d-flex align-items-center">
            <img src="{{asset('img/buet_logo.png')}}" width="50" alt="logo">
            <h5 class="m-0">BUET Dept. of MME</h5>
        </div>
        <div>
            <a href="#" class="text-dark fw-semibold">Contact</a>
        </div>
    </div>
</div>

<!-- Verification Section -->
<div class="container my-5">
    <div class="mx-auto verify-box" style="max-width: 1200px;">
        <div class="text-center verify-header">
            Report Verification <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-question-circle" viewBox="0 0 16 16">
                <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
                <path d="M5.255 5.786a.237.237 0 0 0 .241.247h.825c.138 0 .248-.113.266-.25.09-.656.54-1.134 1.342-1.134.686 0 1.314.343 1.314 1.168 0 .635-.374.927-.965 1.371-.673.489-1.206 1.06-1.168 1.987l.003.217a.25.25 0 0 0 .25.246h.811a.25.25 0 0 0 .25-.25v-.105c0-.718.273-.927 1.01-1.486.609-.463 1.244-.977 1.244-2.056 0-1.511-1.276-2.241-2.673-2.241-1.267 0-2.655.59-2.75 2.286m1.557 5.763c0 .533.425.927 1.01.927.609 0 1.028-.394 1.028-.927 0-.552-.42-.94-1.029-.94-.584 0-1.009.388-1.009.94"/>
            </svg>
        </div>

        <div class="p-4 text-center">
            <form class="flex-wrap gap-2 d-flex justify-content-center">
                <input type="text" class="form-control w-50" placeholder="Enter QR Code Text" value="3qxu7udda6j">
                <button class="px-4 btn btn-danger">Verify Report</button>
            </form>

            <!-- Success Message -->
            <div class="mt-4 success-box">
                "Report found and Ready for Delivery on <strong>Nov 29, 2025</strong>."
                You can <a href="#" class="fw-bold text-success">Download</a> the report to verify authenticity.
            </div>
        </div>

    </div>
</div>


<div class="container my-5">
    <div class="mx-auto verify-box" style="max-width: 1200px;">
        <div class="text-center verify-header">
            Job Status Checking <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-question-circle" viewBox="0 0 16 16">
                <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
                <path d="M5.255 5.786a.237.237 0 0 0 .241.247h.825c.138 0 .248-.113.266-.25.09-.656.54-1.134 1.342-1.134.686 0 1.314.343 1.314 1.168 0 .635-.374.927-.965 1.371-.673.489-1.206 1.06-1.168 1.987l.003.217a.25.25 0 0 0 .25.246h.811a.25.25 0 0 0 .25-.25v-.105c0-.718.273-.927 1.01-1.486.609-.463 1.244-.977 1.244-2.056 0-1.511-1.276-2.241-2.673-2.241-1.267 0-2.655.59-2.75 2.286m1.557 5.763c0 .533.425.927 1.01.927.609 0 1.028-.394 1.028-.927 0-.552-.42-.94-1.029-.94-.584 0-1.009.388-1.009.94"/>
            </svg>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="check-box text-center">
                    <div class="mb-4">
                        <label class="form-label fw-bold">BRTC Number</label>
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="XXXX-XXXXX" />
                            <span class="input-group-text bg-transparent border-0 text-white">/MME/Fiscal Year</span>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Deposit Slip Number</label>
                        <input type="text" class="form-control" placeholder="XXXX-XXXXX" />
                    </div>

                    <button class="btn btn-status px-4">Check Status</button>
                </div>
            </div>
        </div>

    </div>
</div>


<footer class="main-footer hidden-print">
    <!-- To the right -->
    <div class="text-center">
        <p> Dept. of MME, Old Academic Building, 1st Floor, Bangladesh University of Engineering and Technology (BUET)</p>
        <p> +880 1741 362 504; +880 2 55666 000 ext 7629; brtcmme@mme.buet.ac.bd; <a href="http://mme.buet.ac.bd/">Department of MME</a></p>
        <p>Technical Support <a href="#" target="_blank">Codeboxr</a></p>
    </div>
</footer>



<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
