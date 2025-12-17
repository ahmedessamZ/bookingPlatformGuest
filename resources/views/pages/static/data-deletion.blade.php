<x-layout.app-layout>

    @section('page-title', __('Booking') . ' | ' . __('Account and Data Deletion'))

    @section('meta-data')
        <meta name="description" content="Booking Home Page">
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap"
              rel="stylesheet">
    @endsection

    <section class="sm:px-5 md:px-5 xl:px-32 2xl:px-62 mt-36">
        <h2 class="text-lg font-medium text-black mb-7">Account and Data Deletion</h2>

        <h3 class="pt-8 pb-3 text-base font-normal text-gray-700 transition-all duration-300 hover:text-black">Overview</h3>
        <p>
            At Booking, we value your privacy and offer you the option to delete your account and personal data directly through our app. This section outlines the steps to delete your account using the in-app feature.
        </p>

        <h3 class="pt-8 pb-3 text-base font-normal text-gray-700 transition-all duration-300 hover:text-black">1. How to Delete Your Account</h3>
        <p>
            To delete your account and associated personal data, follow these steps:
        </p>
        <ol>
            <li>Log in to your Booking account through the mobile app.</li>
            <li>Navigate to the <strong>Account Settings</strong> section.</li>
            <li>Select the <strong>Delete Account</strong> option.</li>
            <li>Confirm your choice by following the on-screen instructions.</li>
        </ol>
        <p>
            Once the process is initiated, your account and associated data will be permanently deleted.
        </p>

        <h3 class="pt-8 pb-3 text-base font-normal text-gray-700 transition-all duration-300 hover:text-black">2. Processing Your Request</h3>
        <p>
            Upon confirmation, the app will:
        </p>
        <ul>
            <li>Initiate the deletion of your account and associated data.</li>
            <li>Ensure the process is completed within 30 days.</li>
            <li>Send you a notification once the deletion is successful.</li>
        </ul>

        <h3 class="pt-8 pb-3 text-base font-normal text-gray-700 transition-all duration-300 hover:text-black">3. Data That Cannot Be Deleted</h3>
        <p>
            Certain data may be retained as required by law or for legitimate business purposes, such as:
        </p>
        <ul>
            <li>Transaction records for auditing and compliance purposes.</li>
            <li>Data related to legal obligations or disputes.</li>
        </ul>

        <h3 class="pt-8 pb-3 text-base font-normal text-gray-700 transition-all duration-300 hover:text-black">4. Need Assistance?</h3>
        <p>
            If you encounter any issues while deleting your account, please contact our support team at <a href="mailto:info@Booking.com">info@Booking.com</a>.
        </p>
    </section>

</x-layout.app-layout>
