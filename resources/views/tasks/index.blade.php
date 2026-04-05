<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            إدارة المهام (CRUD + Soft Delete)
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <h3 class="text-lg font-bold mb-4">قائمة المهام الحالية</h3>
                <table class="w-full border mb-8">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border p-2">العنوان</th>
                            <th class="border p-2">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tasks as $task)
                            <tr>
                                <td class="border p-2">{{ $task->title }}</td>
                                <td class="border p-2 text-center">
                                    <form action="{{ route('tasks.destroy', $task) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-600 font-bold">حذف ناعم (Soft Delete)</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <h3 class="text-lg font-bold mb-4 text-red-500">المهام المحذوفة (Soft Deleted)</h3>
                <table class="w-full border">
                    <tbody class="bg-red-50">
                        @foreach($trashed as $item)
                            <tr>
                                <td class="border p-2 text-gray-500">{{ $item->title }}</td>
                                <td class="border p-2 text-center italic text-gray-400">موجودة في قاعدة البيانات ولكن "مخفية"</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</x-app-layout>