

jQuery(document).ready(function($) {
    "use strict";
    $(".login_btn_click").on("click", function () {
        $("#email").val("admin@thesparkbiz.com");
        $("#password").val("123456");
        $(".login-button").click();
    });
});