"use strict";

var qrcodePlan = (function () {
  var handleGenerateQRCode = () => {
    // var QRCodeElement = document.querySelector('[data-table="qrcode"]');

    var elements = [].slice.call(document.querySelectorAll("[data-qrcode]"));
    elements.map(function (QRCodeElement) {
      // var secret = element.getAttribute("data-upload");
      // var type = element.getAttribute("data-type");
      // var chunks = secret.split("-");
      // var statusId = chunks[2];
      // var folder = chunks[0];
      // var systemId = chunks[1];

      // console.log(QRCodeElement);
      // if (QRCodeElement) {
      //
      // e.preventDefault();
      var systemId = QRCodeElement.getAttribute("data-system-id");
      // console.log(systemId);

      api.get("qrcode/download/qrcodePlan/" + systemId).then((response) => {
        // Clear previous qrcodePlan
        document.getElementById("qrcodePlan-" + systemId).innerHTML = "";
        console.log(response.url);
        var url = response.url;

        // Use a different variable name to avoid confusion with the QRCode library
        var qrcodePlanInstance = new QRCode(
          document.getElementById("qrcodePlan-" + systemId),
          {
            text: url,
            width: 256,
            height: 256,
            colorDark: "#000000",
            colorLight: "#ffffff",
            correctLevel: QRCode.CorrectLevel.H, // Use direct value
            typeNumber: -1,
          }
        );

        // Convert the QR code canvas to a data URL (PNG format)
        var qrCodeCanvas = document
          .getElementById("qrcodePlan-" + systemId)
          .getElementsByTagName("canvas")[0];
        var qrCodeDataUrl = qrCodeCanvas.toDataURL("image/png");

        // Set the download link's href to the generated QR code image URL
        var downloadLink = document.getElementById("downloadLink-" + systemId);
        downloadLink.href = qrCodeDataUrl;

        // console.log(url);
        // console.log(downloadLink.href);

        QRCodeElement.addEventListener("click", function (e) {
          downloadLink.click();
        });

        // Trigger a click event on the download link to initiate the download
      });
    });
    // } else {
    //   console.error('QRCode element with data-table="qrcode" not found.');
    // }
  };

  return {
    // Public functions
    init: function () {
      handleGenerateQRCode();
    },
  };
})();

// On document ready
KTUtil.onDOMContentLoaded(function () {
  qrcodePlan.init();
});
