$(".customForm").submit(function (event) {
    event.preventDefault();
    var form = $(this);
    var url = form.attr("action");
    var type = form.attr("method");
    var redirectUrl = form.attr("redirectUrl");
    var btnText = form.find("button:submit").html();
    $("button:submit").prop("disabled", true);
    $("button:submit").html(
        '<div class="spinner-border" role="status">' +
            '<span class="sr-only" > Loading... </span>' +
            "</div>"
    );
    $(".customError").remove();
    $.ajax({
        url: url,
        type: type,
        data: new FormData(this),
        dataType: "json",
        contentType: false,
        cache: false,
        processData: false,
        success: function (response) {
            sendFormSuccess(response, form);
            if (redirectUrl) {
                window.location.replace(redirectUrl);
            } else {
                form.find("button:submit").html(btnText);
                form.find("button:submit").prop("disabled", false);
            }
        },
        error: function (error) {
            form.find("button:submit").html(btnText);
            form.find("button:submit").prop("disabled", false);
            sendFormError(error, form);
        },
    });
});

function sendFormSuccess(response, form) {
    var html =
        '<div class="alert alert-success alert-dismissible fade show customError" role="alert">' +
        '<span class="alert-text" >' +
        response.message +
        "</span >" +
        "</div>";
    form.prepend(html);
}

function sendFormError(response, form) {
    var html =
        '<div class="alert alert-danger alert-dismissible fade show customError" role="alert">' +
        '<span class="alert-text" >' +
        response.responseJSON.message +
        "</span >" +
        "</div>";
    form.prepend(html);
}
