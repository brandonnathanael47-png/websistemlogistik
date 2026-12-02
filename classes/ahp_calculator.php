<?php
// Kelas AHP Calculator - Analitik Hierarchy Process
class AHPCalculator {
    private array $criteriaIds = [];
    private array $comparisonMatrix = [];
    private array $eigenValues = [];
    private array $weights = [];
    private float $ci = 0.0;
    private float $cr = 0.0;

    public function setCriteria(array $criteriaIds): void {
        $this->criteriaIds = $criteriaIds;
    }

    public function setComparisonMatrix(array $matrix): void {
        $this->comparisonMatrix = $matrix;
    }

    public function calculate(): array {
        $n = count($this->criteriaIds);
        if ($n < 2) {
            return ['error' => 'Minimal 2 kriteria diperlukan'];
        }

        $normalizedMatrix = $this->normalizeMatrix();
        $this->calculateEigenValues($normalizedMatrix);
        $this->calculateWeights($normalizedMatrix, $n);

        return [
            'matrix' => $this->comparisonMatrix,
            'normalized_matrix' => $normalizedMatrix,
            'eigen_values' => $this->eigenValues,
            'weights' => $this->weights,
            'ci' => $this->ci,
            'cr' => $this->cr
        ];
    }

    private function normalizeMatrix(): array {
        $n = count($this->criteriaIds);
        $normalized = [];
        $columnSums = [];

        // Hitung jumlah tiap kolom
        for ($j = 0; $j < $n; $j++) {
            $columnSums[$j] = array_sum(array_column($this->comparisonMatrix, $j));
        }

        // Normalisasi matriks
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $normalized[$i][$j] = $this->comparisonMatrix[$i][$j] / $columnSums[$j];
            }
        }

        return $normalized;
    }

    private function calculateEigenValues(array &$normalizedMatrix): void {
        $n = count($this->criteriaIds);
        $total = 0.0;
        
        for ($i = 0; $i < $n; $i++) {
            $this->eigenValues[$i] = array_sum($normalizedMatrix[$i]);
            $total += $this->eigenValues[$i];
        }
        
        if ($total > 0) {
            for ($i = 0; $i < $n; $i++) {
                $this->eigenValues[$i] /= $total;
            }
        }
    }

    private function calculateWeights(array &$normalizedMatrix, int $n): void {
        $this->weights = [];

        for ($i = 0; $i < $n; $i++) {
            $this->weights[$i] = array_sum($normalizedMatrix[$i]);
        }

        $rowSumTotal = array_sum($this->weights);
        if ($rowSumTotal > 0) {
            for ($i = 0; $i < $n; $i++) {
                $this->weights[$i] /= $rowSumTotal;
            }
        } else {
            $this->weights = array_fill(0, $n, 1.0 / $n);
        }

        $lambdaMax = 0;
        for ($i = 0; $i < $n; $i++) {
            $aw = 0;
            for ($j = 0; $j < $n; $j++) {
                $aw += $this->comparisonMatrix[$i][$j] * $this->weights[$j];
            }
            if ($this->weights[$i] > 0) {
                $lambdaMax += $aw / ($this->weights[$i] * $n);
            }
        }

        $this->ci = ($lambdaMax - $n) / ($n - 1);

        $ri = $this->getRandomIndex($n);
        $this->cr = $ri > 0 ? $this->ci / $ri : 0;
    }

    private function getRandomIndex(int $n): float {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare("SELECT ri FROM ri_values WHERE n = ?");
        $stmt->execute([$n]);
        $result = $stmt->fetch();
        return $result ? (float)$result['ri'] : 0;
    }

    public function getWeights(): array {
        return $this->weights;
    }

    public function getConsistencyRatio(): float {
        return $this->cr;
    }

    public function isConsistent(): bool {
        return $this->cr < 0.1;
    }

    public function getCR(): float {
        return $this->cr;
    }

    public function getCI(): float {
        return $this->ci;
    }
}