document.addEventListener('DOMContentLoaded', function () {
  const buttons = document.querySelectorAll('.add-to-cart');

  buttons.forEach(button => {
    button.addEventListener('click', function () {
      const productId = this.getAttribute('data-id');

      fetch(`/cart/add/${productId}`, {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
          'Content-Type': 'application/json'
        },
      })
      .then(res => res.json())
      .then(data => {
        alert(data.message);
      })
      .catch(err => console.error(err));
    });
  });
});
