import { computed } from 'vue';

export interface SalesChartPoint {
    total: number;
    [key: string]: unknown;
}

export interface ChartPoint extends SalesChartPoint {
    x: number;
    y: number;
}

const CHART_WIDTH = 500;
const CHART_HEIGHT = 150;
const PADDING_X = 10;

function line(
    pointA: { x: number; y: number },
    pointB: { x: number; y: number },
) {
    const lengthX = pointB.x - pointA.x;
    const lengthY = pointB.y - pointA.y;

    return {
        length: Math.sqrt(lengthX ** 2 + lengthY ** 2),
        angle: Math.atan2(lengthY, lengthX),
    };
}

function controlPoint(
    current: { x: number; y: number },
    previous: { x: number; y: number } | undefined,
    next: { x: number; y: number } | undefined,
    reverse: boolean,
): [number, number] {
    const p = previous ?? current;
    const n = next ?? current;
    const smoothing = 0.2;
    const o = line(p, n);
    const angle = o.angle + (reverse ? Math.PI : 0);
    const length = o.length * smoothing;
    const x = current.x + Math.cos(angle) * length;
    const y = current.y + Math.sin(angle) * length;

    return [x, y];
}

function bezierCommand(
    point: { x: number; y: number },
    i: number,
    a: { x: number; y: number }[],
): string {
    const [cpsX, cpsY] = controlPoint(a[i - 1], a[i - 2], point, false);
    const [cpeX, cpeY] = controlPoint(point, a[i - 1], a[i + 1], true);

    return `C ${cpsX},${cpsY} ${cpeX},${cpeY} ${point.x},${point.y}`;
}

/** Whether the series ends higher than it starts (flat series count as up). */
export function isTrendingUp(data: SalesChartPoint[]): boolean {
    if (data.length < 2) {
        return true;
    }

    return data[data.length - 1].total >= data[0].total;
}

/** Maps series values onto the fixed 500x150 chart viewport. */
export function computeChartPoints(data: SalesChartPoint[]): ChartPoint[] {
    if (data.length === 0) {
        return [];
    }

    const maxVal = Math.max(...data.map((d) => d.total)) || 1;

    return data.map((d, i) => {
        // A single point would divide by (length - 1) === 0; center it.
        const x =
            data.length === 1
                ? CHART_WIDTH / 2
                : (i / (data.length - 1)) * (CHART_WIDTH - PADDING_X * 2) +
                  PADDING_X;
        const y = CHART_HEIGHT - 20 - (d.total / maxVal) * (CHART_HEIGHT - 40);

        return { ...d, x, y };
    });
}

/** Smooth SVG path through the points (cubic bezier per segment). */
export function buildSmoothPath(points: ChartPoint[]): string {
    if (points.length === 0) {
        return '';
    }

    return points.reduce((acc, point, i, a) => {
        if (i === 0) {
            return `M ${point.x},${point.y}`;
        }

        return `${acc} ${bezierCommand(point, i, a)}`;
    }, '');
}

/** Closed area path under the smooth line, down to the chart baseline. */
export function buildAreaPath(path: string, points: ChartPoint[]): string {
    if (!path || points.length === 0) {
        return '';
    }

    return `${path} L ${points[points.length - 1].x},${CHART_HEIGHT} L ${points[0].x},${CHART_HEIGHT} Z`;
}

/**
 * Chart state for the sales tab: trend direction/color plus the derived
 * SVG geometry. `getData` returns the current report payload (or null).
 */
export function useSalesChart(
    getData: () => { chartData?: SalesChartPoint[] } | null | undefined,
) {
    const series = computed(() => getData()?.chartData ?? []);
    const trendingUp = computed(() => isTrendingUp(series.value));
    const trendColor = computed(() =>
        trendingUp.value ? '#10b981' : '#f43f5e',
    );
    const chartPoints = computed(() => computeChartPoints(series.value));
    const chartPath = computed(() => buildSmoothPath(chartPoints.value));
    const areaPath = computed(() =>
        buildAreaPath(chartPath.value, chartPoints.value),
    );

    return {
        isTrendingUp: trendingUp,
        trendColor,
        chartPoints,
        chartPath,
        areaPath,
    };
}
