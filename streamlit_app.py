import streamlit as st

PRODUCTS = [
    {
        "id": 1,
        "name": "Spanish Latte",
        "category": "Hot Coffee",
        "price": 145.00,
        "description": "Creamy espresso with a smooth caramel finish.",
        "image_url": "https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=900&q=80",
    },
    {
        "id": 2,
        "name": "Cappuccino",
        "category": "Hot Coffee",
        "price": 135.00,
        "description": "Classic espresso drink topped with velvety foam.",
        "image_url": "https://images.unsplash.com/photo-1498804103079-a6351b050096?auto=format&fit=crop&w=900&q=80",
    },
    {
        "id": 3,
        "name": "Americano",
        "category": "Hot Coffee",
        "price": 110.00,
        "description": "Simple espresso and hot water with bold flavor.",
        "image_url": "https://images.unsplash.com/photo-1511920170033-f8396924c348?auto=format&fit=crop&w=900&q=80",
    },
    {
        "id": 4,
        "name": "Matcha Latte",
        "category": "Matcha",
        "price": 150.00,
        "description": "Warm matcha latte with a gentle sweetness.",
        "image_url": "https://images.unsplash.com/photo-1510626176961-4b57ede17aa5?auto=format&fit=crop&w=900&q=80",
    },
    {
        "id": 5,
        "name": "Iced Mocha",
        "category": "Iced Coffee",
        "price": 155.00,
        "description": "Chilled chocolate espresso drink with rich flavor.",
        "image_url": "https://images.unsplash.com/photo-1529070538774-1843cb3265df?auto=format&fit=crop&w=900&q=80",
    },
    {
        "id": 6,
        "name": "Croissant",
        "category": "Pastries",
        "price": 105.00,
        "description": "Flaky butter pastry baked fresh every day.",
        "image_url": "https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=900&q=80",
    },
    {
        "id": 7,
        "name": "Chocolate Chip Cookie",
        "category": "Desserts",
        "price": 75.00,
        "description": "Soft cookie with chocolate chunks in every bite.",
        "image_url": "https://images.unsplash.com/photo-1551022371-7b5e6d0a77c3?auto=format&fit=crop&w=900&q=80",
    },
    {
        "id": 8,
        "name": "Blueberry Cheesecake",
        "category": "Desserts",
        "price": 145.00,
        "description": "Creamy cheesecake topped with a blueberry glaze.",
        "image_url": "https://images.unsplash.com/photo-1499636136210-6f4ee915583e?auto=format&fit=crop&w=900&q=80",
    },
    {
        "id": 9,
        "name": "Pasta",
        "category": "Meals",
        "price": 145.00,
        "description": "Comforting pasta with rich sauce and fresh herbs.",
        "image_url": "https://images.unsplash.com/photo-1525755694124-17bbd8f3e5d4?auto=format&fit=crop&w=900&q=80",
    },
    {
        "id": 10,
        "name": "Fries",
        "category": "Meals",
        "price": 95.00,
        "description": "Crispy golden fries served warm and crunchy.",
        "image_url": "https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=900&q=80",
    },
    {
        "id": 11,
        "name": "Chicken Sandwich",
        "category": "Meals",
        "price": 165.00,
        "description": "Toasted sandwich with tender chicken and greens.",
        "image_url": "https://images.unsplash.com/photo-1543332164-4e6ae5a9df9c?auto=format&fit=crop&w=900&q=80",
    },
]

CATEGORIES = ["All", "Hot Coffee", "Iced Coffee", "Matcha", "Pastries", "Desserts", "Meals"]


def init_session():
    if "cart" not in st.session_state:
        st.session_state.cart = {}
    if "order_submitted" not in st.session_state:
        st.session_state.order_submitted = False
    if "order_info" not in st.session_state:
        st.session_state.order_info = {}


def get_product(product_id):
    return next((item for item in PRODUCTS if item["id"] == product_id), None)


def add_to_cart(product_id):
    cart = st.session_state.cart
    cart[product_id] = cart.get(product_id, 0) + 1
    st.session_state.cart = cart


def remove_from_cart(product_id):
    cart = st.session_state.cart
    cart.pop(product_id, None)
    st.session_state.cart = cart


def update_quantity(product_id, quantity):
    if quantity <= 0:
        remove_from_cart(product_id)
    else:
        st.session_state.cart[product_id] = quantity


def cart_items():
    items = []
    for product_id, quantity in st.session_state.cart.items():
        product = get_product(product_id)
        if product:
            item_total = product["price"] * quantity
            items.append({"product": product, "quantity": quantity, "total": item_total})
    return items


def cart_total():
    return sum(item["total"] for item in cart_items())


def render_product_card(product):
    st.image(product["image_url"], use_column_width=True, caption=product["name"])
    st.markdown(f"**{product['name']}**  ")
    st.markdown(f"_{product['category']}_  ")
    st.markdown(f"₱{product['price']:.2f}  ")
    st.write(product["description"])
    if st.button("Add to Cart", key=f"add_{product['id']}"):
        add_to_cart(product["id"])
        st.experimental_rerun()


def main():
    st.set_page_config(page_title="KIM Cafe Streamlit", layout="wide")
    init_session()

    st.title("KIM Cafe Ordering System")
    st.write("A Streamlit demo for browsing the KIM Cafe menu and placing a sample order.")

    col1, col2 = st.columns([3, 1])

    with col2:
        st.header("Your Cart")
        if not st.session_state.cart:
            st.info("Walang laman ang cart. Magdagdag ng items mula sa menu.")
        else:
            for item in cart_items():
                product = item["product"]
                quantity = item["quantity"]
                cols = st.columns([4, 1, 1])
                cols[0].write(f"**{product['name']}**")
                new_qty = cols[1].number_input("Qty", min_value=0, value=quantity, key=f"qty_{product['id']}")
                cols[2].button("Remove", key=f"remove_{product['id']}", on_click=remove_from_cart, args=(product["id"],))
                if new_qty != quantity:
                    update_quantity(product["id"], new_qty)
                    st.experimental_rerun()
                st.write(f"₱{item['total']:.2f}")
            st.markdown(f"**Total:** ₱{cart_total():.2f}")

            with st.expander("Checkout Form"):
                with st.form("checkout_form"):
                    customer_name = st.text_input("Customer Name")
                    customer_phone = st.text_input("Customer Phone")
                    payment_method = st.selectbox("Payment Method", ["Cash", "GCash", "Credit Card"])
                    submit = st.form_submit_button("Place Order")

                    if submit:
                        if not customer_name.strip():
                            st.error("Please enter your name.")
                        else:
                            st.session_state.order_submitted = True
                            st.session_state.order_info = {
                                "name": customer_name,
                                "phone": customer_phone,
                                "payment": payment_method,
                                "items": cart_items(),
                                "total": cart_total(),
                            }
                            st.session_state.cart = {}
                            st.experimental_rerun()

        st.markdown("---")
        st.write("**Note:** This Streamlit demo stores orders only for the current session and does not connect to MySQL.")

    with col1:
        st.header("Menu")
        search_query = st.text_input("Search drinks or pastries...")
        category = st.selectbox("Category", CATEGORIES)

        filtered = PRODUCTS
        if search_query:
            filtered = [product for product in filtered if search_query.lower() in product["name"].lower() or search_query.lower() in product["category"].lower()]
        if category and category != "All":
            filtered = [product for product in filtered if product["category"] == category]

        if not filtered:
            st.warning("No menu items found.")
        else:
            for product in filtered:
                with st.container():
                    cols = st.columns([1, 2])
                    with cols[0]:
                        st.image(product["image_url"], use_column_width=True)
                    with cols[1]:
                        st.subheader(product["name"])
                        st.write(f"_{product['category']}_")
                        st.write(product["description"])
                        st.write(f"**₱{product['price']:.2f}**")
                        if st.button("Add to Cart", key=f"card_add_{product['id']}"):
                            add_to_cart(product["id"])
                            st.experimental_rerun()
                        st.markdown("---")

    if st.session_state.order_submitted:
        st.success("Order placed successfully!")
        st.write("### Order Summary")
        st.write(f"**Name:** {st.session_state.order_info.get('name')}")
        st.write(f"**Phone:** {st.session_state.order_info.get('phone')}")
        st.write(f"**Payment:** {st.session_state.order_info.get('payment')}")
        st.write(f"**Total:** ₱{st.session_state.order_info.get('total'):.2f}")

        for item in st.session_state.order_info.get("items", []):
            st.write(f"- {item['quantity']} x {item['product']['name']} = ₱{item['total']:.2f}")


if __name__ == "__main__":
    main()
