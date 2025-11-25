// Increment Decrement Value With Price In Order Create Section

$(document).ready(function () {
  alertify.set("notifier", "position", "top-right");
  $(document).on("click", ".increment, .decrement", function () {
    var $row = $(this).closest("tr"); // Get the row for total price update
    var $quantityInput = $row.find(".qty"); // Quantity input field
    var productId = $row.find(".prodId").val(); // Product ID
    var price = parseInt($row.find("td:nth-child(4)").text().trim()); // Get product price
    var totalPriceElement = $row.find("td:nth-child(6)"); // Total price column

    var currentValue = parseInt($quantityInput.val());
    var isIncrement = $(this).hasClass("increment");

    if (!isNaN(currentValue)) {
      var newQty = isIncrement
        ? currentValue + 1
        : Math.max(1, currentValue - 1);
      $quantityInput.val(newQty); // Update input field instantly

      // Calculate and update total price instantly in UI
      var newTotal = price * newQty;
      totalPriceElement.text(newTotal.toLocaleString());

      // Call AJAX to update session on the server
      quantityIncDec(productId, newQty);
    }
  });

  function quantityIncDec(prodId, qty) {
    $.ajax({
      type: "POST",
      url: "orders-code.php",
      data: {
        productIncDec: true,
        product_id: prodId,
        quantity: qty,
      },
      success: function (response) {
        var res = JSON.parse(response);

        if (res.status == 200) {
          // $("#productArea").load(" #productContent");
          alertify.success(res.message);
        } else {
          alertify.error(res.message);
        }
      },
    });
  }

  //   proceed to place order button click

  // $(document).on("click", ".proceedToPlace", function () {
  //   var cphone = $("#cphone").val();
  //   var payment_mode = $("#payment_mode").val();

  //   if (payment_mode == "") {
  //     swal("Select Payment Mode", "Select your payment mode", "warning");
  //     return false;
  //   }

  //   if (cphone == "" || !$.isNumeric(cphone)) {
  //     // Fixed validation
  //     swal("Enter Phone Number", "Enter Valid Phone Number", "warning");
  //     return false;
  //   }

  //   var data = {
  //     proceedToPlaceBtn: true,
  //     cphone: cphone,
  //     payment_mode: payment_mode,
  //   };

  //   // AJAX request
  //   $.ajax({
  //     type: "POST",
  //     url: "orders-code.php",
  //     data: data,
  //     dataType: "json", // Ensure response is treated as JSON
  //     success: function (res) {
  //       console.log("Response:", res); // Debugging output

  //       if (res.status == 200) {
  //         window.location.href = "orders-summary.php";
  //       } else if (res.status == 404) {
  //         swal(res.message, res.message, res.status_type, {
  //           buttons: {
  //             catch: {
  //               text: "Add Customer",
  //               value: "catch",
  //             },
  //             cancel: "Cancel",
  //           },
  //         }).then((value) => {
  //           if (value === "catch") {
  //             $("#addCustomerModal").modal("show");
  //           }
  //         });
  //       } else {
  //         swal(res.message, res.message, res.status_type);
  //       }
  //     },
  //     error: function (xhr, status, error) {
  //       swal("AJAX Error", "Status: " + status + "\nError: " + error, "error");
  //     },
  //   });
  // });

  $(document).ready(function () {
    // Handle the change of payment mode
    $("#payment_mode").change(function () {
      var payment_mode = $(this).val(); // Get the selected payment mode
      console.log("Payment Mode Selected:", payment_mode);

      // Check if 'Card Payment' is selected
      if (payment_mode === "Card Payment") {
        console.log("Card Payment Selected: Showing Card Options");
        $("#cardOptions").show(); // Show the card options dropdown
      } else {
        console.log("Not Card Payment: Hiding Card Options");
        $("#cardOptions").hide(); // Hide the card options dropdown
      }
    });

    // Handle the proceed to place order button
    //   proceed to place order button click

    $(document).on("click", ".proceedToPlace", function () {
      var cphone = $("#cphone").val();
      var payment_mode = $("#payment_mode").val();
      var billing_type = $("#billing_type").val();

      if (payment_mode == "") {
        swal("Select Payment Mode", "Select your payment mode", "warning");
        return false;
      }

      if (cphone == "" || !$.isNumeric(cphone)) {
        // Fixed validation
        swal("Enter Phone Number", "Enter Valid Phone Number", "warning");
        return false;
      }

      var data = {
        proceedToPlaceBtn: true,
        cphone: cphone,
        payment_mode: payment_mode,
        billing_type: billing_type,
      };

      // AJAX request
      $.ajax({
        type: "POST",
        url: "orders-code.php",
        data: data,
        dataType: "json", // Ensure response is treated as JSON
        success: function (res) {
          console.log("Response:", res); // Debugging output

          if (res.status == 200) {
            window.location.href = "orders-summary.php";
          } else if (res.status == 404) {
            swal(res.message, res.message, res.status_type, {
              buttons: {
                catch: {
                  text: "Add Customer",
                  value: "catch",
                },
                cancel: "Cancel",
              },
            }).then((value) => {
              if (value === "catch") {
                $("#addCustomerModal").modal("show");
              }
            });
          } else {
            swal(res.message, res.message, res.status_type);
          }
        },
        error: function (xhr, status, error) {
          swal(
            "AJAX Error",
            "Status: " + status + "\nError: " + error,
            "error"
          );
        },
      });
    });
  });

  // Vendor Proceed To Place Order

  $(document).on("click", ".createInvoice", function () {
    console.log("Hi");
    var vphone = $("#vphone").val();
    var vendor_payment_mode = $("#vpayment_mode").val();

    if (vendor_payment_mode == "") {
      swal("Select Payment Mode", "Select Your Payment Mode", "warning");
      return false;
    }

    if (vphone == "" || !$.isNumeric(vphone)) {
      swal("Enter Phone Number", "Enter Valid Vendor Phone Number", "warning");
      return false;
    }

    var data = {
      createInvoiceBtn: true,
      vphone: vphone,
      payment_mode: vendor_payment_mode,
    };

    // AJAX REQUEST
    $.ajax({
      type: "POST",
      url: "orders-code.php",
      data: data,
      dataType: "json",
      success: function (res) {
        console.log("Response: ", res);

        if (res.status == 200) {
          window.location.href = "vendor-invoice.php";
        } else if (res.status == 404) {
          swal(res.message, res.message, res.status_type, {
            buttons: {
              catch: {
                text: "Add Vendor",
                value: "catch",
              },
              cancel: "Cancel",
            },
          }).then((value) => {
            if (value === "catch") {
              $("#addVendorModal").modal("show");
            }
          });
        } else {
          swal(res.message, res.message, res.status_type);
        }
      },
      error: function (xhr, status, error) {
        swal("AJAX Error", "Status:" + status + "\nError: " + error, "error");
      },
    });
  });

  //   Add customer to customer table

  $(document).on("click", ".saveCustomer", function () {
    var c_name = $("#c_name").val();
    var c_email = $("#c_email").val();
    var c_phone = $("#c_phone").val();
    var c_address = $("#c_address").val();
    var c_city = $("#c_city").val();
    var c_state = $("#c_state").val();
    var c_zipcode = $("#c_zipcode").val();
    var c_country = $("#c_country").val();

    if (c_name != "" && c_phone != "") {
      if ($.isNumeric(c_phone)) {
        var data = {
          saveCustomerBtn: true,
          name: c_name,
          email: c_email,
          phone: c_phone,
          address: c_address,
          city: c_city,
          state: c_state,
          zipcode: c_zipcode,
          country: c_country,
        };

        // ajax code

        $.ajax({
          type: "POST",
          url: "orders-code.php",
          data: data,
          //added now
          dataType: "json",
          success: function (res) {
            if (res.status == 200) {
              swal(res.message, res.message, res.status_type);
              $("#addCustomerModal").modal("hide");
            } else if (res.status == 422) {
              swal(res.message, res.message, res.status_type);
            } else {
              swal(res.message, res.message, res.status_type);
            }
          },
          error: function (xhr, status, error) {
            swal(
              "AJAX Error",
              "Status: " + status + "\nError: " + error,
              "error"
            );
          },
        });
      } else {
        swal("Enter Valid Phone Number", "", "warning");
      }
    } else {
      swal("Please Fill The Required Fields", "", "warning");
    }
  });

  // Add Vendor to Vendor Table

  $(document).on("click", ".saveVendor", function () {
    var v_name = $("#v_name").val();
    var vc_name = $("#vc_name").val();
    var v_phone = $("#v_phone").val();
    var v_email = $("#v_email").val();
    var v_address = $("#v_address").val();

    if (v_name != "" && v_phone != "" && vc_name != "") {
      if ($.isNumeric(v_phone)) {
        var data = {
          saveVendorBtn: true,
          name: v_name,
          cname: vc_name,
          email: v_email,
          phone: v_phone,
          address: v_address,
        };

        // ajax code

        $.ajax({
          type: "POST",
          url: "orders-code.php",
          data: data,
          success: function (response) {
            var res = JSON.parse(response);

            if (res.status == 200) {
              swal(res.message, res.message, res.status_type);
              $("#addVendorModal").modal("hide");
            } else if (res.status == 422) {
              swal(res.message, res.message, res.status_type);
            } else {
              swal(res.message, res.message, res.status_type);
            }
          },
        });
      } else {
        swal("Enter Valid Phone Number", "", "warning");
      }
    } else {
      swal("Please Fill The Required Fields", "", "warning");
    }
  });

  // Order Summary Save Button

  // Order Summary Save Button

  $(document).on("click", "#saveOrder", function () {
    const bt =
      $("#billing_type").val() || $("#billing_type_summary").val() || "";
    $.ajax({
      type: "POST",
      url: "orders-code.php",
      data: {
        saveOrder: true,
        billing_type: bt, // ensure server gets the chosen billing type even if session was lost
      },
      dataType: "json",
      success: function (res) {
        if (res.status == 200) {
          swal(res.message, res.message, res.status_type);
          $("#orderPlaceSuccessMessage").text(res.message);
          $("#orderSuccessModal").modal("show");
        } else {
          swal(res.message, res.message, res.status_type);
        }
      },
      error: function (xhr, status, error) {
        console.log("AJAX Error:", xhr.responseText);
        swal("Error", "Something went wrong!", "error");
      },
    });
  });
});

// Vendor Order summary save button

// $(document).on("click", "#vendorSaveOrder", function () {
//   $.ajax({
//     type: "POST",
//     url: "orders-code.php",
//     data: {
//       vendorSaveOrder: true,
//     },
//     dataType: "json",
//     success: function (res) {
//       console.log("AJAX Success Response:", res); // Debugging

//       if (res.status == 200) {
//         swal(res.message, res.message, res.status_type);

//         // Remove rows from the table dynamically
//         if (res.removedIds && res.removedIds.length > 0) {
//           res.removedIds.forEach(function (id) {
//             $("#order-row-" + id).remove(); // Removes the row with the specific order ID
//           });
//         }

//         $("#venderOrderPlaceSuccessMessage").text(res.message);
//         $("#venderOrderSuccessModal").modal("show");
//       } else {
//         swal(res.message, res.message, res.status_type);
//       }
//     },
//     error: function (xhr, status, error) {
//       console.log("AJAX Error Response:", xhr.responseText);
//       swal("Error", "Something Went Wrong!", "error");
//     },
//   });
// });

$(document).on("click", "#vendorSaveOrder", function () {
  var vphone = $("#vphone").val();
  var vpayment_mode = $("#vpayment_mode").val();

  if (vphone == "" || vpayment_mode == "") {
    swal(
      "Warning",
      "Please enter Vendor Phone and Select Payment Mode",
      "warning"
    );
    return false;
  }

  $.ajax({
    type: "POST",
    url: "orders-code.php",
    data: {
      vphone: vphone,
      payment_mode: vpayment_mode,
      vendorSaveOrder: true,
    },
    dataType: "json",
    success: function (res) {
      console.log("AJAX Success Response:", res); // Debugging

      if (res.status === 200) {
        swal(res.message, res.message, res.status_type);

        // Remove rows from the table dynamically
        if (res.removedIds && res.removedIds.length > 0) {
          res.removedIds.forEach(function (id) {
            $("#order-row-" + id).fadeOut("slow", function () {
              $(this).remove(); // Removes the row with the specific order ID
            });
          });
        }

        $("#venderOrderPlaceSuccessMessage").text(res.message);
        $("#venderOrderSuccessModal").modal("show");
      } else {
        swal(res.message, res.message, res.status_type);
      }
    },
    error: function (xhr, status, error) {
      console.log("AJAX Error Response:", xhr.responseText);
      swal("Error", "Something Went Wrong!", "error");
    },
  });
});

// Print code in js

function printMyBillingArea() {
  var divContents = document.getElementById("myBillingArea").innerHTML;
  var printWindow = window.open("", "", "width=300,height=600");
  printWindow.document.write("<html><head><title>Receipt</title>");
  printWindow.document.write(
    "<style>body{width:72mm;margin:0;font-size:12px;font-family:'Courier New',monospace;} table{width:100%;border-collapse:collapse;} th,td{padding:2px 0;border-bottom:1px dashed #000;}</style>"
  );
  printWindow.document.write("</head><body>");
  printWindow.document.write(divContents);
  printWindow.document.write("</body></html>");
  printWindow.document.close();
  printWindow.print();
}

// download Pdf js logic

window.jsPDF = window.jspdf.jsPDF;
var docPDF = new jsPDF();

function downloadPDF(invoiceNo) {
  var elementHTML = document.querySelector("#myBillingArea");
  docPDF.html(elementHTML, {
    callback: function () {
      docPDF.save(invoiceNo + ".pdf");
    },
    x: 15,
    y: 15,
    width: 170,
    windowWidth: 650,
  });
}

// Vendor order update modal
$(document).ready(function () {
  $(".updateBtn").click(function () {
    var orderId = $(this).data("id");
    $("#orderId").val(orderId);

    // Fetch the current status using AJAX
    $.ajax({
      url: "fetch-low-stock.php",
      type: "GET",
      data: { id: orderId },
      success: function (response) {
        var data = JSON.parse(response);
        $("#status").val(data.status);
      },
    });
  });

  // Submit the form via AJAX
  $("#updateForm").submit(function (e) {
    e.preventDefault();

    $.ajax({
      url: "update-low-stock.php",
      type: "POST",
      data: $("#updateForm").serialize(),
      success: function (response) {
        alert(response);
        location.reload(); // Refresh page after update
      },
    });
  });
});

// Deleting product from vendor-create-order

$(document).ready(function () {
  $(".updateBtn").click(function () {
    var orderId = $(this).data("id");
    $("#orderId").val(orderId);

    // Fetch the current status using AJAX
    $.ajax({
      url: "fetch-low-stock.php",
      type: "GET",
      data: {
        id: orderId,
      },
      success: function (response) {
        var data = JSON.parse(response);
        $("#status").val(data.status);
      },
    });
  });

  // Submit the update form via AJAX
  $("#updateForm").submit(function (e) {
    e.preventDefault();

    $.ajax({
      url: "update-low-stock.php",
      type: "POST",
      data: $("#updateForm").serialize(),
      success: function (response) {
        alert(response);
        location.reload(); // Refresh page after update
      },
    });
  });

  // Handle delete request
  $(".removeBtn").click(function () {
    var orderId = $(this).data("id");

    if (confirm("Are you sure you want to delete this order?")) {
      $.ajax({
        url: "delete-low-stock.php",
        type: "POST",
        data: {
          id: orderId,
        },
        success: function (response) {
          alert(response);
          location.reload(); // Refresh the table after deletion
        },
      });
    }
  });
});

// Print code for vendor-order
// function printBillingSection() {
//   var divContents = document.getElementById("billingSection").innerHTML;
//   var a = window.open("", "");
//   a.document.write("<html><title>POS System in PHP</title>");
//   a.document.write('<body style="font-family: fangsong;">');
//   a.document.write(divContents);
//   a.document.write("</body></html>");
//   a.document.close();
//   a.print();
// }

function printVendorBill() {
  var divContents = document.getElementById("billingSection").innerHTML;
  var a = window.open("", "");
  a.document.write("<html><title>POS System Vendor</title>");
  a.document.write('<body style="font-family: fangsong">');
  a.document.write(divContents);
  a.document.write("</body></html>");
  a.document.close();
  a.print();
}

// download Pdf js logic for vendor

window.jsPDF = window.jspdf.jsPDF;
var docPDF = new jsPDF();

function downloadVendorPDF(invoiceNo) {
  var elementHTML = document.querySelector("#billingSection");
  docPDF.html(elementHTML, {
    callback: function () {
      docPDF.save(invoiceNo + ".pdf");
    },
    x: 15,
    y: 15,
    width: 170,
    windowWidth: 650,
  });
}

// Barcode scanning

// Physical Barcode

// document.addEventListener("keydown", function (event) {
//   if (event.key === "Enter") {
//     let barcode = document.getElementById("barcodeInput").value;
//     searchProduct(barcode);
//   }
// });

// function searchProduct(barcode) {
//   fetch(`/getProduct?barcode=${barcode}`)
//     .then((response) => response.json())
//     .then((data) => console.log(data))
//     .catch((error) => console.error(error));
// }

// Using Camera For BArcode Scanning

// Quagga.init(
//   {
//     inputStream: {
//       type: "LiveStream",
//       constraints: { width: 640, height: 480 },
//     },
//     decoder: { readers: ["ean_reader", "code_128_reader"] },
//   },
//   function (err) {
//     if (!err) {
//       Quagga.start();
//     }
//   }
// );

// Quagga.onDetected(function (result) {
//   let barcode = result.codeResult.code;
//   searchProduct(barcode);
// });
