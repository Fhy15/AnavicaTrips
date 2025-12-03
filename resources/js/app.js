import './bootstrap';

// document.addEventListener('alpine:init', () => {
//     Alpine.data('products', () => ({
//         items: [
//             { id:1, name: 'MtBromo', img: 'css/gambar/bromo1.jpeg', price: 1000000 },
//             { id:2, name: 'MtPangrango', img: 'css/gambar/pangrango1.jpeg', price: 700000 },
//             { id:3, name: 'MtGede', img: 'css/gambar/gede1.jpeg', price: 700000 },
//             { id:4, name: 'MtCikuray', img: 'css/gambar/cikuray1.jpeg', price: 600000 },
//             { id:5, name: 'MtCiremai', img: 'css/gambar/ciremai1.jpeg', price: 900000 },
//             { id:6, name: 'MtPatuha', img: 'css/gambar/patuha1.jpeg', price: 500000 },
//             { id:7, name: 'MtSalak', img: 'salak1.jpeg', price: 400000 },
//             { id:8, name: 'pancol', img: 'bromo1.jpeg', price: 1000000 },
//         ],
//     }));
// });

function tripCart() {
    return {
        items: [],
        
        loadCart() {
            let cart = localStorage.getItem('trip_cart');
            this.items = cart ? JSON.parse(cart) : [];
        },

        saveCart() {
            localStorage.setItem('trip_cart', JSON.stringify(this.items));
        },

        addItem(trip) {
            let found = this.items.find(i => i.id === trip.id);

            if (found) {
                found.qty++;
            } else {
                this.items.push({
                    id: trip.id,
                    title: trip.title,
                    price: trip.price,
                    qty: 1
                });
            }

            this.saveCart();
        },

        removeItem(id) {
            this.items = this.items.filter(i => i.id !== id);
            this.saveCart();
        },

        clearCart() {
            this.items = [];
            this.saveCart();
        },

        get total() {
            return this.items.reduce((sum, item) => sum + item.price * item.qty, 0);
        }
    }
}