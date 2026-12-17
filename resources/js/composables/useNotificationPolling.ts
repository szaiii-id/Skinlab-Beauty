/**
 * Notification polling guard.
 *
 * The notifications endpoint requires authentication. Polling it for guests
 * only produces 401 noise on every public page, so polling (and the realtime
 * listener) starts exclusively when the Inertia auth prop carries a user.
 */

export interface RealtimeNotificationPayload {
    title: string;
    body: string;
}

type NotificationUser = { id?: number | string } | null | undefined;

export function hasAuthenticatedUser(user: NotificationUser): boolean {
    return (
        user !== null &&
        user !== undefined &&
        typeof user === 'object' &&
        user.id !== undefined &&
        user.id !== null &&
        user.id !== ''
    );
}

/**
 * Start fetching + realtime subscription for signed-in users only.
 *
 * @returns true when polling was started, false when skipped for a guest.
 */
export function startNotificationPolling(
    user: NotificationUser,
    load: () => void,
    subscribe: (
        handler: (payload: RealtimeNotificationPayload) => void,
    ) => void,
    onMessage: (payload: RealtimeNotificationPayload) => void,
): boolean {
    if (!hasAuthenticatedUser(user)) {
        return false;
    }

    load();
    subscribe(onMessage);

    return true;
}
