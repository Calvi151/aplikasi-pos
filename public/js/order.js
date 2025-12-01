$(function() {
    const orderedList = []
    const $submitBtn = $('#submit-order')

    const fmtRp = (n) => 'Rp ' + Number(n).toLocaleString('id-ID')

    function refreshCartState() {
        const totalSum = orderedList.reduce((s, it) => s + Number(it.price), 0)
        $('#total-cell').text(fmtRp(totalSum))
        $('#order_payload').val(JSON.stringify({ items: orderedList, total: totalSum }))
        $submitBtn.prop('disabled', orderedList.length === 0)
    }

    $submitBtn.prop('disabled', true)

    $('.btn-add').on('click', function(e) {
        e.preventDefault()
        const $card = $(this).closest('.card-body')
        const name = $card.find('.card-title').text().trim()
        const price = Number($card.find('.id_product').data('price'))
        const id = Number($card.find('.id_product').val())

        const idx = orderedList.findIndex(it => it.id === id)
        if (idx === -1) {
            orderedList.push({ id, name, qty: 1, unitPrice: price, price })
            $('#tbl-cart tbody').append(`
                <tr data-id="${id}">
                    <td>${name}</td>
                    <td class="qty">1</td>
                    <td class="price">${fmtRp(price)}</td>
                </tr>
            `)
        } else {
            orderedList[idx].qty += 1
            orderedList[idx].price = orderedList[idx].qty * orderedList[idx].unitPrice
            const $row = $(`#tbl-cart tbody tr[data-id="${id}"]`)
            $row.find('.qty').text(orderedList[idx].qty)
            $row.find('.price').text(fmtRp(orderedList[idx].price))
        }

        refreshCartState()
    })

  
  // Ketika tombol submit ditekan → tampilkan modal
$('#submit-order').on('click', function () {
    const total = $('#total-cell').text();
    $('#confirm-total').text(total);
    $('#confirmSubmitModal').modal('show');
});

// Jika konfirmasi "YA"
$('#confirm-submit-btn').on('click', function () {
    $('#order-form').submit();
});
  // ...tambahkan kode submit order di sini jika ada modal
})
