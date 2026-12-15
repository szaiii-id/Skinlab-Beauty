import { describe, expect, it } from 'vitest';
import {
    buildAreaPath,
    buildSmoothPath,
    computeChartPoints,
    isTrendingUp,
    useSalesChart,
} from './useSalesChart';

describe('computeChartPoints', () => {
    it('returns no points for an empty series', () => {
        expect(computeChartPoints([])).toEqual([]);
    });

    it('centers a single point with finite coordinates (no division by zero)', () => {
        const [point] = computeChartPoints([{ total: 500 }]);

        expect(Number.isFinite(point.x)).toBe(true);
        expect(Number.isFinite(point.y)).toBe(true);
        expect(point.x).toBe(250);
    });

    it('spreads points across the viewport and normalizes the max to the top', () => {
        const points = computeChartPoints([
            { total: 0 },
            { total: 50 },
            { total: 100 },
        ]);

        expect(points.map((p) => p.x)).toEqual([10, 250, 490]);
        // y is inverted: larger totals sit higher (smaller y). Baseline 130,
        // peak at 20, middle halfway.
        expect(points.map((p) => p.y)).toEqual([130, 75, 20]);
    });

    it('keeps the original fields on each point', () => {
        const [point] = computeChartPoints([{ total: 10, label: 'Jan' }]);

        expect(point.label).toBe('Jan');
        expect(point.total).toBe(10);
    });
});

describe('buildSmoothPath / buildAreaPath', () => {
    it('builds an empty path for no points', () => {
        expect(buildSmoothPath([])).toBe('');
        expect(buildAreaPath('', [])).toBe('');
    });

    it('starts with M and adds a cubic segment per additional point', () => {
        const points = computeChartPoints([
            { total: 10 },
            { total: 20 },
            { total: 30 },
        ]);
        const path = buildSmoothPath(points);

        expect(path.startsWith('M ')).toBe(true);
        expect(path.match(/C /g)).toHaveLength(2);
    });

    it('closes the area path along the baseline', () => {
        const points = computeChartPoints([{ total: 10 }, { total: 20 }]);
        const area = buildAreaPath(buildSmoothPath(points), points);

        expect(area.endsWith('Z')).toBe(true);
        expect(area).toContain('L 490,150');
        expect(area).toContain('L 10,150');
    });
});

describe('isTrendingUp', () => {
    it('is true for fewer than two points', () => {
        expect(isTrendingUp([])).toBe(true);
        expect(isTrendingUp([{ total: 5 }])).toBe(true);
    });

    it('compares last vs first total', () => {
        expect(isTrendingUp([{ total: 1 }, { total: 2 }])).toBe(true);
        expect(isTrendingUp([{ total: 2 }, { total: 1 }])).toBe(false);
        expect(isTrendingUp([{ total: 3 }, { total: 3 }])).toBe(true);
    });
});

describe('useSalesChart', () => {
    it('derives trend color and geometry from the payload', () => {
        const chart = useSalesChart(() => ({
            chartData: [{ total: 100 }, { total: 50 }],
        }));

        expect(chart.isTrendingUp.value).toBe(false);
        expect(chart.trendColor.value).toBe('#f43f5e');
        expect(chart.chartPoints.value).toHaveLength(2);
        expect(chart.chartPath.value.startsWith('M ')).toBe(true);
        expect(chart.areaPath.value.endsWith('Z')).toBe(true);
    });

    it('tolerates a missing payload', () => {
        const chart = useSalesChart(() => null);

        expect(chart.chartPoints.value).toEqual([]);
        expect(chart.chartPath.value).toBe('');
        expect(chart.isTrendingUp.value).toBe(true);
    });
});
