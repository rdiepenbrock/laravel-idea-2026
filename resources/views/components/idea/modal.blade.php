@props(['idea' => new App\Models\Idea()])

<x-modal name="{{ $idea->exists ? 'edit-idea' : 'create-idea'}}" title="{{ $idea->exists ? 'Edit Idea' : 'Create Idea'}}">
    <form
        x-data="{
                    status: @js(old('status', $idea->status->value)),
                    newLink: '',
                    newStep: '',
                    links: @js(old('links', $idea->links ?? [])),
                    steps: @js(old('steps', $idea->steps->map->only(['id', 'description', 'completed']))),
                    hasImage: false
                }"
        method="POST"
        action="{{ $idea->exists ? route('idea.update', $idea) :  route('idea.store') }}"
        :enctype="hasImage ? 'multipart/form-data' : false"
    >
        @csrf

        @if ($idea->exists)
            @method('PATCH')
        @endif

        <div class="space-y-6">
            <x-form.field label="Title"
                          name="title"
                          placeholder="Enter a title for your Idea"
                          autofocus
                          required
                          :value="$idea->title"
            />

            <div class="space-y-3">
                <label for="status" class="label">Status</label>
                <div class="flex gap-x-3">
                    @foreach(App\IdeaStatus::cases() as $status)
                        <button type="button"
                                @click="status = @js($status->value)"
                                data-test="button-status-{{ $status->value }}"
                                class="btn flex-1 h-10"
                                :class="{'btn-outlined': status !== @js($status->value) }"
                        >
                            {{ $status->label() }}
                        </button>
                    @endforeach

                    <input type="hidden" name="status" :value="status">
                </div>
                <x-form.error name="status" />
            </div>

            <x-form.field label="Description"
                          name="description"
                          type="textarea"
                          placeholder="Describe your idea..."
                          :value="$idea->description"
            />

            <div class="space-y-3">
                <label for="image" class="label">Featured image</label>

                @if($idea->image_path)
                    <div class="space-y-2">
                        <img src="{{ asset('storage/'.$idea->image_path) }}" alt="" class="w-full h-48 object-cover rounded-lg">
                        <button class="btn btn-outlined h-10 w-full" form="delete-image-form">Remove Image</button>
                    </div>
                @endif

                <input type="file"
                       name="image"
                       accept="image/*"
                       @change="hasImage = $event.target.files.length > 0"

                />
                <x-form.error name="image" />
            </div>

            <div>
                <fieldset class="space-y-3">
                    <legend class="label">Steps</legend>

                    <template x-for="(step, index) in steps" :key="step.id || index">
                        <div class="flex gap-x-2 items-center">
                            <input class="input" :name="`steps[${index}][description]`" x-model="step.description" readonly>
                            <input class="hidden" :name="`steps[${index}][completed]`" :value="step.completed ? '1' : '0'" readonly>

                            <button type="button"
                                    class="btn"
                                    data-test="remove-step-button"
                                    @click="steps.splice(index, 1)"
                                    aria-label="Remove step button"
                            >
                                remove
                            </button>
                        </div>
                    </template>

                    <div class="flex gap-x-2 items-center">
                        <input x-model="newStep"
                               id="new-step"
                               data-test="new-step-input"
                               placeholder="What needs to be done?"
                               class="input flex-1"
                               spellcheck="false"
                        >
                        <button type="button"
                                class="btn btn-sm btn-outline"
                                data-test="add-step-button"
                                @click="
                                    steps.push({ description: newStep.trim(), completed: false });
                                    newStep = ''
                                "
                                :disabled="newStep.trim().length === 0"
                                aria-label="Add new Step button"
                        >
                            +
                        </button>
                    </div>
                </fieldset>
            </div>

            <div>
                <fieldset class="space-y-3">
                    <legend class="label">Links</legend>

                    <template x-for="(link, index) in links" :key="link">
                        <div class="flex gap-x-2 items-center">
                            <input class="input" name="links[]" x-model="link" readonly>

                            <button type="button"
                                    class="btn"
                                    data-test="remove-link-button"
                                    @click="links.splice(index, 1)"
                                    aria-label="Remove link button"
                            >
                                remove
                            </button>
                        </div>
                    </template>

                    <div class="flex gap-x-2 items-center">
                        <input x-model="newLink"
                               type="url"
                               id="new-link"
                               data-test="new-link-input"
                               placeholder="https://example.com"
                               class="input flex-1"
                               autocomplete="url"
                               spellcheck="false"
                        >
                        <button type="button"
                                class="btn btn-sm btn-outline"
                                data-test="add-link-button"
                                @click="links.push(newLink.trim()); newLink = ''"
                                :disabled="newLink.trim().length === 0"
                                aria-label="Add new link button"
                        >
                            +
                        </button>
                    </div>
                </fieldset>
            </div>

            <div class="flex justify-end gap-x-5">
                <button type="button" @click="$dispatch('close-modal')">Cancel</button>
                <button type="submit" class="btn">{{ $idea->exists ? 'Update' : 'Create' }}</button>
            </div>
        </div>
    </form>

    @if($idea->image_path)
    <form id="delete-image-form" method="POST" action="{{ route('idea.image.destroy', $idea) }}">
        @csrf
        @method('DELETE')
    </form>
    @endif
</x-modal>
