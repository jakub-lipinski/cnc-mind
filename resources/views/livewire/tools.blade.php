<div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
    <flux:card
        class="pb-2 relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-xl border dark:border-zinc-700">
        <div class="w-full flex items-start flex-col gap-4 md:flex-row md:justify-between md:items-center">
            <div class="text-left rtl:text-right">
                <flux:heading size="lg">{{ __('Tools') }}</flux:heading>
                <flux:text class="mt-1">{{ __('List of tools available in the system.') }}</flux:text>
            </div>
            <flux:button wire:click="createTool" class="cursor-pointer" variant="primary">{{ __('Add Tool') }}
            </flux:button>
        </div>
        <flux:table bleed container:class="mt-6">
            <flux:table.columns class="border-none">
                <flux:table.column class="{{ $tools->count() > 0 ? '' : 'border-none' }}">{{ __('Tool name') }}
                </flux:table.column>
                <flux:table.column class="{{ $tools->count() > 0 ? '' : 'border-none' }}">{{ __('Tool type') }}
                </flux:table.column>
                <flux:table.column class="{{ $tools->count() > 0 ? '' : 'border-none' }}">{{ __('Tool material') }}
                </flux:table.column>
                <flux:table.column class="{{ $tools->count() > 0 ? '' : 'border-none' }}">{{ __('Actions') }}
                </flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @foreach ($tools as $tool)
                    <flux:table.row class="" :key="$tool->id">
                        <flux:table.cell variant="strong" class="py-4 whitespace-nowrap">
                            <span>{{ $tool->name }}</span>
                        </flux:table.cell>
                        <flux:table.cell><span>{{ $tool->typeLabel() }}</span></flux:table.cell>
                        <flux:table.cell><span>{{ $tool->materialLabel() }}</span></flux:table.cell>
                        <flux:table.cell>
                            <div>
                                <flux:dropdown>
                                    <flux:button variant="ghost" size="sm" icon="ellipsis-horizontal">
                                    </flux:button>
                                    <flux:menu>
                                        <flux:menu.item wire:click="editTool({{ $tool }})"
                                            icon="pencil-square">{{ __('Edit') }}</flux:menu.item>
                                        <flux:menu.item wire:click="showDeleteToolModal({{ $tool }})"
                                            icon="trash">{{ __('Delete') }}</flux:menu.item>
                                    </flux:menu>
                                </flux:dropdown>
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @endforeach
            </flux:table.rows>

        </flux:table>

    </flux:card>
    @if ($tools->count() > 0)
        <flux:pagination :paginator="$tools" />
    @endif

    <!-- Create tool modal -->
    <flux:modal name="create-tool" class="w-3/4 md:w-lg">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">{{ __('Add Tool') }}</flux:heading>
                <flux:text class="mt-2">
                    {{ __('Enter technical parameters to add a new tool to the inventory.') }}
                </flux:text>
            </div>

            <form wire:submit="storeTool" class="w-full flex flex-col gap-4">
                <flux:input wire:model="name" label="{{ __('Tool name') }}" placeholder="{{ __('Display name') }}" />
                <div class="w-full flex flex-col md:flex-row gap-4">
                    <div class="w-full md:w-1/2">
                        <flux:select wire:model.live="type" class="w-full" label="{{ __('Tool type') }}"
                            placeholder="{{ __('Tool type') }}">
                            <flux:select.option value="end_mill">{{ __('End mill') }}</flux:select.option>
                            <flux:select.option value="turning_tool">{{ __('Turning tool') }}</flux:select.option>
                            <flux:select.option value="drill">{{ __('Drill') }}</flux:select.option>
                            <flux:select.option value="face_mill">{{ __('Face mill') }}</flux:select.option>
                            <flux:select.option value="center_drill">{{ __('Center drill') }}</flux:select.option>
                        </flux:select>
                    </div>

                    <div class="w-full md:w-1/2">
                        <flux:select wire:model="material" class="w-full" label="{{ __('Tool material') }}"
                            placeholder="{{ __('Tool material') }}">
                            <flux:select.option value="solid_carbide">{{ __('Solid Carbide') }}
                            </flux:select.option>
                            <flux:select.option value="hss">{{ __('HSS') }}</flux:select.option>
                            <flux:select.option value="carbide_insert">{{ __('Carbide (Insert)') }}
                            </flux:select.option>
                            <flux:select.option value="pcd">{{ __('PCD (Diamond)') }}</flux:select.option>
                            <flux:select.option value="ceramic">{{ __('Ceramic') }}</flux:select.option>
                        </flux:select>
                    </div>
                </div>
                @if ($type == 'turning_tool')
                    <div class="w-full flex flex-col md:flex-row gap-4">
                        <div class="w-full md:w-1/2">
                            <flux:select wire:model="insert_shape" class="w-full" label="{{ __('Insert shape') }}"
                                placeholder="{{ __('Insert shape') }}">
                                <flux:select.option value="c">{{ __('C (80° Rhombic)') }}</flux:select.option>
                                <flux:select.option value="d">{{ __('D (55° Rhombic)') }}</flux:select.option>
                                <flux:select.option value="t">{{ __('T (Triangle)') }}</flux:select.option>
                                <flux:select.option value="w">{{ __('W (Trigon)') }}</flux:select.option>
                                <flux:select.option value="s">{{ __('S (Square)') }}</flux:select.option>
                                <flux:select.option value="v">{{ __('V (35° Rhombic)') }}</flux:select.option>
                                <flux:select.option value="r">{{ __('R (Round)') }}</flux:select.option>
                            </flux:select>
                        </div>

                        <div class="w-full md:w-1/2">
                            <flux:input wire:model="insert_code" class="w-full" label="{{ __('Insert code') }}"
                                placeholder="{{ __('Insert code') }}" />
                        </div>
                    </div>
                @endif
                @if ($type != 'turning_tool')
                    <div class="w-full flex flex-col md:flex-row gap-4">
                        <flux:field class="w-full md:w-1/2">
                            <flux:label>{{ __('Diameter') }}</flux:label>
                            <flux:input.group>
                                <flux:input wire:model="diameter" placeholder="{{ __('Tool diameter') }}" />
                                <flux:input.group.suffix>mm</flux:input.group.suffix>
                            </flux:input.group>
                        </flux:field>

                        <div class="w-full md:w-1/2">
                            <flux:select wire:model="flutes" class="w-full" label="{{ __('Flutes') }}"
                                placeholder="{{ __('Flutes count') }}">
                                <flux:select.option value="1">1 {{ __('Flute') }}</flux:select.option>
                                <flux:select.option value="2">2 {{ __('Flutes') }}</flux:select.option>
                                <flux:select.option value="3">3 {{ __('Flutes') }}</flux:select.option>
                                <flux:select.option value="4">4 {{ __('Flutes') }}</flux:select.option>
                                <flux:select.option value="5">5 {{ __('Flutes') }}</flux:select.option>
                                <flux:select.option value="6">6 {{ __('Flutes') }}</flux:select.option>
                                <flux:select.option value="7">7 {{ __('Flutes') }}</flux:select.option>
                                <flux:select.option value="8">8 {{ __('Flutes') }}</flux:select.option>
                                <flux:select.option value="9">9 {{ __('Flutes') }}</flux:select.option>
                                <flux:select.option value="10">10 {{ __('Flutes') }}</flux:select.option>
                                <flux:select.option value="11">11 {{ __('Flutes') }}</flux:select.option>
                                <flux:select.option value="12">12 {{ __('Flutes') }}</flux:select.option>
                            </flux:select>
                        </div>
                    </div>
                @endif
                <div class="flex">
                    <flux:spacer />
                    <flux:button class="cursor-pointer w-full" type="submit" variant="primary">
                        {{ __('Add Tool') }}</flux:button>
                </div>
            </form>
        </div>
    </flux:modal>

    <!-- Edit tool modal -->
    <flux:modal name="edit-tool" class="w-3/4 md:w-lg" flyout>
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">{{ __('Edit Tool') }}</flux:heading>
                <flux:text class="mt-2">{{ __('Modify tool parameters, dimensions, or type.') }}</flux:text>
            </div>

            <form wire:submit="updateTool" class="w-full flex flex-col gap-4">
                <flux:input wire:model="name" label="{{ __('Tool name') }}"
                    placeholder="{{ __('Display name') }}" />
                <div class="w-full flex flex-col md:flex-row gap-4">
                    <div class="w-full md:w-1/2">
                        <flux:select wire:model.live="type" class="w-full" label="{{ __('Tool type') }}"
                            placeholder="{{ __('Tool type') }}">
                            <flux:select.option value="end_mill">{{ __('End mill') }}</flux:select.option>
                            <flux:select.option value="turning_tool">{{ __('Turning tool') }}</flux:select.option>
                            <flux:select.option value="drill">{{ __('Drill') }}</flux:select.option>
                            <flux:select.option value="face_mill">{{ __('Face mill') }}</flux:select.option>
                            <flux:select.option value="center_drill">{{ __('Center drill') }}</flux:select.option>
                        </flux:select>
                    </div>

                    <div class="w-full md:w-1/2">
                        <flux:select wire:model="material" class="w-full" label="{{ __('Tool material') }}"
                            placeholder="{{ __('Tool material') }}">
                            <flux:select.option value="solid_carbide">{{ __('Solid Carbide') }}
                            </flux:select.option>
                            <flux:select.option value="hss">{{ __('HSS') }}</flux:select.option>
                            <flux:select.option value="carbide_insert">{{ __('Carbide (Insert)') }}
                            </flux:select.option>
                            <flux:select.option value="pcd">{{ __('PCD (Diamond)') }}</flux:select.option>
                            <flux:select.option value="ceramic">{{ __('Ceramic') }}</flux:select.option>
                        </flux:select>
                    </div>
                </div>
                @if ($type == 'turning_tool')
                    <div class="w-full flex flex-col md:flex-row gap-4">
                        <div class="w-full md:w-1/2">
                            <flux:select wire:model="insert_shape" class="w-full" label="{{ __('Insert shape') }}"
                                placeholder="{{ __('Insert shape') }}">
                                <flux:select.option value="c">{{ __('C (80° Rhombic)') }}
                                </flux:select.option>
                                <flux:select.option value="d">{{ __('D (55° Rhombic)') }}
                                </flux:select.option>
                                <flux:select.option value="t">{{ __('T (Triangle)') }}</flux:select.option>
                                <flux:select.option value="w">{{ __('W (Trigon)') }}</flux:select.option>
                                <flux:select.option value="s">{{ __('S (Square)') }}</flux:select.option>
                                <flux:select.option value="v">{{ __('V (35° Rhombic)') }}
                                </flux:select.option>
                                <flux:select.option value="r">{{ __('R (Round)') }}</flux:select.option>
                            </flux:select>
                        </div>

                        <div class="w-full md:w-1/2">
                            <flux:input wire:model="insert_code" class="w-full" label="{{ __('Insert code') }}"
                                placeholder="{{ __('Insert code') }}" />
                        </div>
                    </div>
                    @endif @if ($type != 'turning_tool')
                        <div class="w-full flex flex-col md:flex-row gap-4">
                            <flux:field class="w-full md:w-1/2">
                                <flux:label>{{ __('Diameter') }}</flux:label>
                                <flux:input.group>
                                    <flux:input wire:model="diameter" placeholder="{{ __('Tool diameter') }}" />
                                    <flux:input.group.suffix>mm</flux:input.group.suffix>
                                </flux:input.group>
                            </flux:field>

                            <div class="w-full md:w-1/2">
                                <flux:select wire:model="flutes" class="w-full" label="{{ __('Flutes') }}"
                                    placeholder="{{ __('Flutes count') }}">
                                    <flux:select.option value="1">1 {{ __('Flute') }}</flux:select.option>
                                    <flux:select.option value="2">2 {{ __('Flutes') }}</flux:select.option>
                                    <flux:select.option value="3">3 {{ __('Flutes') }}</flux:select.option>
                                    <flux:select.option value="4">4 {{ __('Flutes') }}</flux:select.option>
                                    <flux:select.option value="5">5 {{ __('Flutes') }}</flux:select.option>
                                    <flux:select.option value="6">6 {{ __('Flutes') }}</flux:select.option>
                                    <flux:select.option value="7">7 {{ __('Flutes') }}</flux:select.option>
                                    <flux:select.option value="8">8 {{ __('Flutes') }}</flux:select.option>
                                    <flux:select.option value="9">9 {{ __('Flutes') }}</flux:select.option>
                                    <flux:select.option value="10">10 {{ __('Flutes') }}
                                    </flux:select.option>
                                    <flux:select.option value="11">11 {{ __('Flutes') }}
                                    </flux:select.option>
                                    <flux:select.option value="12">12 {{ __('Flutes') }}
                                    </flux:select.option>
                                </flux:select>
                            </div>
                        </div>
                    @endif
                    <div class="flex">
                        <flux:spacer />
                        <flux:button class="cursor-pointer" type="submit" variant="primary">
                            {{ __('Save Changes') }}</flux:button>
                    </div>
            </form>
        </div>
    </flux:modal>

    <!-- Delete tool modal -->
    <flux:modal name="delete-tool" class="w-3/4 md:w-lg">
        <div class="flex flex-col gap-4 justify-center items-center">
            <flux:heading size="lg">{{ __('Delete Tool') }}</flux:heading>
            <flux:text class="text-center">
                {{ __('Are you sure you want to delete this tool? This operation cannot be undone.') }}
            </flux:text>
            <div class="flex gap-2">
                <flux:modal.close>
                    <flux:button class="cursor-pointer">{{ __('Cancel') }}</flux:button>
                </flux:modal.close>
                <flux:button wire:click="deleteTool" variant="danger" class="cursor-pointer">
                    {{ __('Delete') }}</flux:button>
            </div>
    </flux:modal>
</div>
