@props(['headers', 'rows', 'pagination' => null, 'emptyTitle' => 'Nothing to show yet', 'emptyDescription' => 'Items will appear here when they are available.'])
@if(count($rows))
    <div class="overflow-hidden rounded-2xl border border-line bg-white">
        <table class="data-table w-full border-collapse text-left text-sm">
            <caption class="sr-only">{{ $attributes->get('caption', 'Data table') }}</caption>
            <thead class="bg-[#F6F2FF] text-xs uppercase tracking-wide text-muted"><tr>
                @foreach($headers as $header)<th scope="col" class="px-4 py-3 font-semibold">{{ $header }}</th>@endforeach
            </tr></thead>
            <tbody class="divide-y divide-line">
                @foreach($rows as $row)
                    <tr>
                        @foreach($headers as $key => $header)
                            <td data-label="{{ $header }}" class="px-4 py-3 text-ink">{{ data_get($row, $key) }}</td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if($pagination) <div class="mt-4">{{ $pagination->links() }}</div> @endif
@else
    <x-empty-state :title="$emptyTitle" :description="$emptyDescription" />
@endif
