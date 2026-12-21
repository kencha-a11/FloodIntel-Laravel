<?php

namespace App\Services\Sitrep;

use App\Models\FieldReport;
use App\Models\Sitrep;
use RuntimeException;

class FieldReportMapper
{
    public function __construct(
        private FieldReportValueMapper $values,
        private WaterLevelMapper $waterLevels,
        private FloodReportMapper $floods,
        private PopulationMapper $populations,
        private IncidentMapper $incidents,
        private RoadBridgeMapper $roadBridges,
        private LifelineMapper $lifelines,
        private DamagedHousesMapper $damagedHouses,
        private DamageLossMapper $damageLoss,
        private OtherIncidentMapper $otherIncidents,
        private AssistanceMapper $assistance,
        private CasualtyMapper $casualties,
    ) {
    }

    public function map(Sitrep $sitrep, FieldReport $report): void
    {
        $data = $this->values->extract($report);

        match ($report->reportType?->slug) {
            'water-level-monitoring',
            'pampanga-river-monitoring' => $this->waterLevels->map(
                    $sitrep,
                    $report,
                    $data
                ),

            'flood-incident' => $this->mapFlood(
                $sitrep,
                $report,
                $data
            ),

            'affected-population' =>
                $this->populations->map($sitrep, $report, $data),

            'evacuation-rescue' =>
                $this->incidents->map($sitrep, $report, $data),

            'flood-situation-report' => $this->mapFloodSituation(
                $sitrep,
                $report,
                $data
            ),

            'road-bridge-status' => $this->mapRoadBridge(
                $sitrep,
                $report,
                $data
            ),

            'lifelines-status',
            'power-interruption',
            'communications-interruption',
            'water-supply-interruption' => $this->mapLifeline(
                    $sitrep,
                    $report,
                    $data
                ),

            'damaged-houses-assessment' => $this->damagedHouses->map(
                $sitrep,
                $report,
                $data
            ),

            'damage-loss-assessment' => $this->damageLoss->map(
                $sitrep,
                $report,
                $data
            ),

            'other-incidents-response' => $this->otherIncidents->map(
                $sitrep,
                $report,
                $data
            ),

            'assistance-provided' => $this->assistance->map(
                $sitrep,
                $report,
                $data
            ),

            'casualties-missing-persons' => $this->casualties->map(
                $sitrep,
                $report,
                $data
            ),

            default => throw new RuntimeException(
                "No SitRep mapper is registered for report type '{$report->reportType?->slug}' in field report #{$report->id}."
            ),
        };
    }

    private function mapFlood(
        Sitrep $sitrep,
        FieldReport $report,
        array $data
    ): void {
        $this->floods->map($sitrep, $report, $data);

        $this->incidents->mapFlood($sitrep, $report, $data);
    }

    private function mapFloodSituation(
        Sitrep $sitrep,
        FieldReport $report,
        array $data
    ): void {
        $this->floods->mapSituation($sitrep, $report, $data);

        $this->incidents->mapFloodSituation(
            $sitrep,
            $report,
            $data
        );
    }

    private function mapRoadBridge(
        Sitrep $sitrep,
        FieldReport $report,
        array $data
    ): void {
        $this->roadBridges->map($sitrep, $report, $data);

        $this->incidents->mapRoadBridge(
            $sitrep,
            $report,
            $data
        );
    }

    private function mapLifeline(
        Sitrep $sitrep,
        FieldReport $report,
        array $data
    ): void {
        $this->lifelines->map($sitrep, $report, $data);

        $this->incidents->mapLifeline(
            $sitrep,
            $report,
            $data
        );
    }
}