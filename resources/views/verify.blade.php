<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OTP Verification</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="bg-white shadow-lg rounded-xl p-8 w-96 text-center">
        <h2 class="text-2xl font-bold text-gray-800 mb-2">OTP Verification</h2>
        <p class="text-gray-500 mb-6">Enter the 6-digit OTP sent to your email</p>

        <form action="{{ route('verify.otp') }}" method="POST">
            @csrf
            <div class="flex justify-between mb-6">
                <input type="text" name="otp" maxlength="1" class="otp-input w-14 h-14 border-2 border-gray-300 rounded-lg text-center text-xl font-bold focus:border-blue-500 outline-none" required>
              
            </div>

            <button type="submit" class="w-full bg-blue-500 hover:bg-blue-600 text-white py-3 rounded-lg font-semibold transition-all duration-300">Verify OTP</button>
        </form>

        <p class="mt-6 text-gray-500 text-sm">Didn't receive the OTP? <a href="#" class="text-blue-500 hover:underline">Resend</a></p>
    </div>

    <script>
        // Auto move to next input
        const inputs = document.querySelectorAll('.otp-input');
        inputs.forEach((input, index) => {
            input.addEventListener('input', () => {
                if (input.value.length === 1 && index < inputs.length - 1) {
                    inputs[index + 1].focus();
                }
            });
            input.addEventListener('keydown', (e) => {
                if (e.key === "Backspace" && index > 0 && !input.value) {
                    inputs[index - 1].focus();
                }
            });
        });

        // SweetAlert for success/error
        // @if(session('success'))
        //     Swal.fire({
        //         icon: 'success',
        //         title: '✅ Success!',
        //         text: '{{ session('success') }}',
        //         showConfirmButton: false,
        //         timer: 2000
        //     });
        // @elseif(session('error'))
        //     Swal.fire({
        //         icon: 'error',
        //         title: '❌ Oops!',
        //         text: '{{ session('error') }}',
        //         showConfirmButton: false,
        //         timer: 2000
        //     });
        // @endif
    </script>

</body>
</html>
