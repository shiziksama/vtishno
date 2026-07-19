<x-mail::message>
# New order {{ $order->number }}

Customer: {{ $order->customer_name }}  
Email: {{ $order->email }}  
Phone: {{ $order->phone }}  
Country: {{ $order->country_code }}  
Total: **<x-store.price :amount="$order->total_usd_cents" :currency="$order->display_currency" :locale="$order->locale" />**

<x-mail::button :url="url('/admin/orders/'.$order->id.'/edit')">
Open order
</x-mail::button>
</x-mail::message>
