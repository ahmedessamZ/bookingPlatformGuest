<script>
    let userAgent = navigator.userAgent.toLowerCase();
    let Android = userAgent.indexOf("android") > -1;

    if(Android) {
        window.location.href = "https://play.google.com/store/apps/details?id={{env('ANDROID_APP', 'com.intcore.Booking')}}";
    }else{
        window.location.href = "https://apps.apple.com/us/app/{{env('IOS_APP')}}";
    }
</script>
