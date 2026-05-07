<x-layout>
    <div>
        <header class="py-8 md:py-12">
            <h1 class="text-3xl font-bold">Ideas</h1>
            <p class="text-muted-foreground text-sm mt-2">
                Capture your thoughts. Make a plan.
            </p>
        </header>

        <x-card x-data
                data-test="create-idea-button"
                is="button"
                type="button"
                @click="$dispatch('open-modal', 'create-idea')"
                class="mt-10 cursor-pointer h-32 w-full text-left"
        >
            <p>What's new?</p>
        </x-card>

        <div class="mt-10">
            <a class="btn {{ request()->has('status') ? 'btn-outlined' : '' }}"
               href="/ideas">
                All ideas  <span class="text-xs pl-3">{{ $statusCounts->get('all') }}</span>
            </a>

            @foreach(App\IdeaStatus::cases() as $status)
            <a class="btn {{ request('status') === $status->value ? '' : 'btn-outlined' }}"
               href="/ideas?status={{ $status->value }}">
                {{ $status->label() }} <span class="text-xs pl-3">{{ $statusCounts->get($status->value) }}</span>
            </a>
            @endforeach
        </div>

        <div class="text-muted-foreground mt-10">
            <div class="grid md:grid-cols-2 gap-6">
                @forelse($ideas as $idea)
                   <x-card href="{{ route('idea.show', $idea) }}">
                       @if($idea->image_path)
                           <div class="mb-4 -mx-4 -mt-4 rounded-t-lg overflow-hidden">
                               <img src="{{ asset('storage/'.$idea->image_path) }}" alt="" class="w-full h-48 object-cover">
                           </div>
                       @endif
                       <h3 class="text-foreground text-lg">{{ $idea->title }}</h3>
                       <div class="mt-1">
                           <x-idea.status status="{{ $idea->status }}">
                               {{ $idea->status->label() }}
                           </x-idea.status>
                       </div>

                       <div class="mt-5 line-clamp-3">{{ $idea->description }}</div>
                       <div class="mt-4">{{ $idea->created_at->diffForHumans() }}</div>
                   </x-card>
                @empty
                    <x-card>
                        <p>No ideas found at this time.</p>
                    </x-card>
                @endforelse
            </div>
        </div>

        <x-modal name="create-idea" title="New Idea">
            <form
                x-data="{
                    status: 'pending',
                    newLink: '',
                    newStep: '',
                    links: [],
                    steps: [],
                    hasImage: false
                }"
                method="POST"
                action="{{ route('idea.store') }}"
                :enctype="hasImage ? 'multipart/form-data' : false"
            >
                @csrf

                <div class="space-y-6">
                    <x-form.field label="Title"
                                  name="title"
                                  placeholder="Enter a title for your Idea"
                                  autofocus
                                  required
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
                    />

                    <div class="space-y-3">
                        <label for="image" class="label">Upload an image</label>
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

                            <template x-for="(step, index) in steps" :key="step">
                                <div class="flex gap-x-2 items-center">
                                    <input class="input" name="steps[]" x-model="step" readonly>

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
                                        @click="steps.push(newStep.trim()); newStep = ''"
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
                        <button type="submit" class="btn">Create</button>
                    </div>
                </div>
            </form>
        </x-modal>
    </div>
</x-layout>
