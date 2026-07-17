<x-mail::message>
# New order {{ $order->number }}

Customer: {{ $order->customer_name }}  
Email: {{ $order->email }}  
Phone: {{ $order->phone }}  
Country: {{ $order->country_code }}  
Total: **${{ number_format($order->total_usd_cents / 100, 2) }} USD**

<x-mail::button :url="url('/admin/orders/'.$order->id.'/edit')">
Open order
</x-mail::button>
</x-mail::message>

