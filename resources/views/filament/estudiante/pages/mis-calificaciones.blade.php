<x-filament-panels::page>

    {{-- Filtros --}}
    <x-filament::section>
        <x-slot name="heading">Filtrar calificaciones</x-slot>
        <x-slot name="description">Selecciona el año de estudio para ver tus notas organizadas por materia</x-slot>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1.25rem;">
            <div>
                <p class="fi-fo-field-wrp-label" style="margin-bottom: .375rem;">
                    Año de estudio
                </p>
                <x-filament::input.wrapper>
                    <x-filament::input.select wire:model.live="anioEstudio">
                        <option value="">— Selecciona un año —</option>
                        <option value="1">Primer Año</option>
                        <option value="2">Segundo Año</option>
                        <option value="3">Tercer Año</option>
                    </x-filament::input.select>
                </x-filament::input.wrapper>
            </div>

            @if(count($carrerasOptions) > 1)
                <div>
                    <p class="fi-fo-field-wrp-label" style="margin-bottom: .375rem;">
                        Carrera
                    </p>
                    <x-filament::input.wrapper>
                        <x-filament::input.select wire:model.live="carreraId">
                            <option value="">— Todas las carreras —</option>
                            @foreach($carrerasOptions as $id => $nombre)
                                <option value="{{ $id }}" @selected($carreraId == $id)>
                                    {{ $nombre }}
                                </option>
                            @endforeach
                        </x-filament::input.select>
                    </x-filament::input.wrapper>
                </div>
            @endif
        </div>
    </x-filament::section>

    {{-- Tabla pivot --}}
    @if($anioEstudio)
        @if($pivot['hasData'])
            <x-filament::section>
                <x-slot name="heading">{{ $nombreAnio }}</x-slot>
                <x-slot name="description">
                    {{ count($pivot['rows']) }} {{ count($pivot['rows']) === 1 ? 'materia' : 'materias' }} ·
                    {{ count($pivot['periodos']) }} {{ count($pivot['periodos']) === 1 ? 'período' : 'períodos' }} de evaluación
                </x-slot>

                <div class="fi-ta-ctn">
                    <div class="fi-ta-main">
                        <div style="overflow-x: auto; -webkit-overflow-scrolling: touch;">
                            <table class="fi-ta-table">
                                <thead>
                                    <tr>
                                        <th class="fi-ta-header-cell" style="min-width: 220px; text-align: left;">
                                            Materia
                                        </th>
                                        @foreach($pivot['periodos'] as $periodo)
                                            <th class="fi-ta-header-cell" style="min-width: 110px; text-align: center;">
                                                {{ $periodo->nombre }}
                                            </th>
                                        @endforeach
                                        <th class="fi-ta-header-cell" style="min-width: 100px; text-align: center;">
                                            Promedio
                                        </th>
                                        <th class="fi-ta-header-cell" style="min-width: 100px; text-align: center;">
                                            Estado
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pivot['rows'] as $row)
                                        @php
                                            $promedio = $row['promedio'];
                                            $estadoColor = $promedio === null ? null
                                                : ($promedio >= 70 ? 'success' : ($promedio >= 51 ? 'warning' : 'danger'));
                                        @endphp
                                        <tr class="fi-ta-row fi-ta-row-not-reorderable">
                                            <td class="fi-ta-cell" style="font-weight: 500; text-align: left;">
                                                {{ $row['curso'] }}
                                            </td>
                                            @foreach($pivot['periodos'] as $periodo)
                                                @php
                                                    $nota = $row['notas'][$periodo->id] ?? null;
                                                    $notaColor = $nota === null ? null
                                                        : ($nota >= 70 ? 'success' : ($nota >= 51 ? 'warning' : 'danger'));
                                                @endphp
                                                <td class="fi-ta-cell" style="text-align: center;">
                                                    @if($nota !== null)
                                                        <x-filament::badge :color="$notaColor">
                                                            {{ number_format($nota, 2) }}
                                                        </x-filament::badge>
                                                    @else
                                                        <span style="color: var(--gray-400);">—</span>
                                                    @endif
                                                </td>
                                            @endforeach
                                            <td class="fi-ta-cell" style="text-align: center;">
                                                @if($promedio !== null)
                                                    <x-filament::badge :color="$estadoColor">
                                                        {{ number_format($promedio, 2) }}
                                                    </x-filament::badge>
                                                @else
                                                    <span style="color: var(--gray-400);">—</span>
                                                @endif
                                            </td>
                                            <td class="fi-ta-cell" style="text-align: center;">
                                                @if($promedio !== null)
                                                    @if($promedio >= 51)
                                                        <x-filament::badge color="success">Aprobado</x-filament::badge>
                                                    @else
                                                        <x-filament::badge color="danger">Reprobado</x-filament::badge>
                                                    @endif
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </x-filament::section>

        @else
            <x-filament::section>
                <div style="text-align: center; padding: 3rem 1rem;">
                    <x-filament::icon
                        icon="heroicon-o-academic-cap"
                        style="width: 3rem; height: 3rem; margin: 0 auto 1rem; color: var(--gray-400);"
                    />
                    <p style="font-weight: 600; margin-bottom: .25rem;">
                        Sin calificaciones para {{ $nombreAnio }}
                    </p>
                    <p style="color: var(--gray-500);">
                        No tienes notas registradas para el año seleccionado.
                    </p>
                </div>
            </x-filament::section>
        @endif
    @endif

</x-filament-panels::page>
