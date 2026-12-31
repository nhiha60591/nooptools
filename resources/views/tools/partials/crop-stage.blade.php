{{--
    Crop stage (config/tools.php "crop" => true): the picked image with a box to
    drag and resize. The box is kept in the workspace's crop_x, crop_y, width and
    height options, in image pixels. Always left to right, like the image itself.
--}}
<div x-data="toolCropper()" x-show="input" x-cloak class="m-4 flex min-h-72 flex-1 items-center justify-center lg:min-h-[26rem]" dir="ltr">
    <div class="relative touch-none overflow-hidden rounded-lg select-none" x-on:pointermove="drag($event)" x-on:pointerup="drop()" x-on:pointercancel="drop()">
        <img x-ref="picture" x-bind:src="input || null" x-on:load="imageLoaded()" alt="" draggable="false" class="block max-h-[26rem] max-w-full" />
        <div
            x-show="image.width"
            x-bind:style="boxStyle()"
            x-on:pointerdown="grab($event, 'move')"
            x-on:keydown="nudge($event)"
            tabindex="0"
            role="group"
            aria-label="{{ $tool->labels()['crop_area'] ?? '' }}"
            class="absolute cursor-move border-2 border-white shadow-[0_0_0_9999px_rgb(0_0_0/0.5)] outline-1 outline-indigo-500 focus-visible:outline-2"
        >
            @foreach (['nw' => 'top-0 left-0 cursor-nwse-resize', 'ne' => 'top-0 right-0 cursor-nesw-resize', 'sw' => 'bottom-0 left-0 cursor-nesw-resize', 'se' => 'right-0 bottom-0 cursor-nwse-resize'] as $corner => $classes)
                <span x-on:pointerdown.stop="grab($event, '{{ $corner }}')" class="absolute size-5 rounded-full border-2 border-white bg-indigo-600 shadow {{ $classes }}" aria-hidden="true"></span>
            @endforeach
        </div>
    </div>
</div>
