<script>
     $(document).on('click', '.add-to-wishlist', function () {
        let productId = $(this).data('id');
        let optionId = JSON.parse($(this).attr('data-variation-id') || '[]');
        let carat = $(this).attr('data-carat');

        let btn = $(this);
        showButtonLoader(btn);

        $.ajax({
            url: "{{ route('add.to.wishlist') }}",
            type: "POST",
            data: {
                product_id: productId, _token: "{{ csrf_token() }}",
                variation_id: optionId, 
                carat: carat
            },
            success: function (res) {
                if(res.status==true){
                    $('.wishlis-count').text(res.dataCount);
                    toastr.success(res.message);
                }
                if(res.status ==false){
                    toastr.error(res.message);
                }
            },
            error: function () {
                toastr.error('Something went wrong');
            },
            complete: function () {
                hideButtonLoader(btn);
            }
        });
    });

    $(document).on('click', '.add-to-cart', function () {
        let productId = $(this).data('id'); 
        let optionId = JSON.parse($(this).attr('data-variation-id') || '[]');
        let carat = $(this).attr('data-carat');

        let btn = $(this);
        showButtonLoader(btn);

        console.log(carat)
        $.ajax({
            url: "{{ route('add.to.cart') }}",
            type: "POST",
            data: {
                product_id: productId, _token: "{{ csrf_token() }}" ,
                variation_id: optionId,
                carat: carat
            },
            success: function (res) {
                if(res.status==true){
                    $('.cart-count-cart').text(res.dataCount);
                    let cartHtml = '';
                    if (res.cartItems.length === 0) {
                        cartHtml = '<p class="empty-cart">Cart is empty</p>';
                    } else {
                        $.each(res.cartItems, function (index, item) {

                            let totalPrice = 0.0;

                            if( item.product.product_type == 'attribute'){
                                totalPrice =  item.variation_price * item.quantity;
                            }
                            else{
                                totalPrice = item.product.total_price * item.quantity;
                            }

                            cartHtml += `
                                <div class="cart-item">
                                    <span>${item.product.name}</span>
                                    <span>(Qty:${item.quantity})</span>
                                    <span>₹${totalPrice}</span>
                                </div>
                            `;
                        });
                    }
                    $('#miniCartItems').html(cartHtml);

                    toastr.success(res.message);
                }
                if(res.status ==false){
                    toastr.error(res.message);
                }
            },
            error: function () {
                toastr.error('something went wrong');
            },
            complete: function () {
                hideButtonLoader(btn);
            }
        });
    });

    function showButtonLoader(btn) {
        btn.data('original-html', btn.html());
        btn.addClass('btn-loading');
        btn.html('<span class="btn-spinner"></span>');
    }

    function hideButtonLoader(btn) {
        btn.removeClass('btn-loading');
        btn.html(btn.data('original-html'));
    }


</script>