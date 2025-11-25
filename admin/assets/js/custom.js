$(document).ready(function () {
  alertify.set("notifier", "position", "top-right");
  // Increment Function
  $(document).on("click", ".increment", function () {
    var $quantityInput = $(this).closest(".qtyBox").find(".qty");
    var productId = $(this).closest(".qtyBox").find(".prodId").val();

    // current value
    var currentValue = parseInt($quantityInput.val());

    // condition
    if (!isNaN(currentValue)) {
      var qtyVal = currentValue + 1;
      $quantityInput.val(qtyVal);
      quantityIncDec(productId, qtyVal);
    }
  });

  // Decrement Function
  $(document).on("click", ".decrement", function () {
    var $quantityInput = $(this).closest(".qtyBox").find(".qty");
    var productId = $(this).closest(".qtyBox").find(".prodId").val();

    // current value
    var currentValue = parseInt($quantityInput.val());

    // condition
    if (!isNaN(currentValue) && currentValue > 1) {
      var qtyVal = currentValue - 1;
      $quantityInput.val(qtyVal);
      quantityIncDec(productId, qtyVal);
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
          // window.location.reload();
          $("#productArea").load(" #productContent");
          alertify.success(res.message);
        } else {
          $("#productArea").load(" #productContent");
          alertify.error(res.message);
        }
      },
      // success: function (response) {
      //   console.log("Raw response:", response); // Debugging
      //   try {
      //     var res = JSON.parse(response);
      //     console.log("Parsed response:", res); // Debugging

      //     if (res.status == 200) {
      //       window.location.reload();
      //       alertify.success(res.message);
      //     } else {
      //       alertify.error(res.message);
      //     }
      //   } catch (e) {
      //     console.error("JSON Parsing Error:", e);
      //     console.error("Server Response:", response);
      //   }
      // },
    });
  }
});
