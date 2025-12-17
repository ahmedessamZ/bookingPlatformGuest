<x-layout.app-layout>

    @section('page-title', __('Booking') . ' | ' . __('Data Deletion Policy for Hosts'))

    @section('meta-data')
        <meta name="description" content="Booking Home Page">
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap"
              rel="stylesheet">
    @endsection

    <section class="sm:px-5 md:px-5 xl:px-32 2xl:px-62 mt-36">
        <h2 class="pt-8 pb-3 text-lg font-medium text-black mb-7">Requesting Account and Data Deletion</h2>

        <h3 class="pt-8 pb-3 text-base font-normal text-gray-700 transition-all duration-300 hover:text-black">1. Overview</h3>
        <p>
            At Booking, we respect the privacy of our hosts and provide a secure process for requesting the deletion of your account and associated data. If you wish to delete your host account, you must contact us directly. This ensures proper verification and protection of your data.
        </p>

        <h3 class="pt-8 pb-3 text-base font-normal text-gray-700 transition-all duration-300 hover:text-black">2. How to Request Data Deletion</h3>
        <p>
            To request account and data deletion, please contact our support team via email at <a href="mailto:info@Booking.com">info@Booking.com</a>. In your request, include the following details to help us process your request efficiently:
        </p>
        <ul>
            <li>Your full name</li>
            <li>The email address associated with your host account</li>
            <li>A brief statement confirming your request to delete your account and all associated data</li>
        </ul>

        <h3 class="pt-8 pb-3 text-base font-normal text-gray-700 transition-all duration-300 hover:text-black">3. Verification and Processing</h3>
        <p>
            After receiving your request, our team will:
        </p>
        <ul>
            <li>Verify your identity to ensure the security of your account.</li>
            <li>Process your request within 30 days as per our policy.</li>
            <li>Notify you via email once the deletion process is complete.</li>
        </ul>

        <h3 class="pt-8 pb-3 text-base font-normal text-gray-700 transition-all duration-300 hover:text-black">4. Retention of Certain Data</h3>
        <p>
            Please note that we may be required to retain certain data for legal or regulatory purposes, such as:
        </p>
        <ul>
            <li>Transaction records for auditing or compliance purposes</li>
            <li>Data related to legal obligations, disputes, or fraud prevention</li>
        </ul>
        <p>
            This retained data will not be used for any other purpose.
        </p>

        <h3 class="pt-8 pb-3 text-base font-normal text-gray-700 transition-all duration-300 hover:text-black">5. Contact Us</h3>
        <p>
            For any questions or assistance regarding the account and data deletion process, please reach out to us at <a href="mailto:info@Booking.com">info@Booking.com</a>.
        </p>
    </section>

</x-layout.app-layout>
