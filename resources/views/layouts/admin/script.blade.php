<!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>

    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('vendor/jquery-easing/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('js/sb-admin-2.min.js') }}"></script>

    <!-- Page level plugins -->
    <script src="vendor/chart.js/Chart.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="js/demo/chart-area-demo.js"></script>
    <script src="js/demo/chart-pie-demo.js"></script>

   <script>
    @if(session('success'))
        Swal.fire({
        title: "{{ session('success') }}",
        width: 600,
        padding: "1.5em",
        color: "#4e73df",
        background: "#fff",
        icon: "success",
        iconColor: "#1cc88a",
        showConfirmButton: false,
        timer: 2000,
        backdrop: `
            rgba(0, 0, 0, 0.6)
        `
        });
    @endif
   </script>
