

<table class="table-auto w-full border bg-gray-500">
    <p class="bg-gray-500 text-black-500 font-large text- bold text-center text-4xl">Users</p>

    <thead class="bg-black-500 text-white">
        <tr>
            <th class="border px-6 py-3 text-center font-large text-bold">ID</th>
            <th class="border px-6 py-3 text-center font-large text-bold">Name</th>
            <th class="border px-6 py-3 text-center font-large text-bold">Email</th>
        </tr>
    </thead>
    <tbody class="divide-y divide-gray-200">
        @foreach ($users as $user)
        <tr>      
            <td class="px-6 py-4 whitespace-nowrap text-center">{{ $user->id }}</td>      
            <td class="px-6 py-4 whitespace-nowrap text-center">{{ $user->name }}</td>      
            <td class="px-6 py-4 whitespace-nowrap text-center">{{ $user->email }}</td>    
        </tr> 
        @endforeach
    </tbody>
</table>