import { describe, expect, it, vi } from 'vitest';
import {
    hasAuthenticatedUser,
    startNotificationPolling,
} from './useNotificationPolling';

describe('hasAuthenticatedUser', () => {
    it.each([null, undefined, {}, { id: null }, { id: '' }])(
        'rejects guest-shaped value %j',
        (user) => {
            expect(hasAuthenticatedUser(user as never)).toBe(false);
        },
    );

    it('accepts a signed-in user', () => {
        expect(hasAuthenticatedUser({ id: 7 })).toBe(true);
        expect(hasAuthenticatedUser({ id: '7' })).toBe(true);
    });
});

describe('startNotificationPolling', () => {
    it('never touches the network or realtime listener for guests', () => {
        const load = vi.fn();
        const subscribe = vi.fn();
        const onMessage = vi.fn();

        const started = startNotificationPolling(
            null,
            load,
            subscribe,
            onMessage,
        );

        expect(started).toBe(false);
        expect(load).not.toHaveBeenCalled();
        expect(subscribe).not.toHaveBeenCalled();
    });

    it('loads and subscribes exactly once for an authenticated customer', () => {
        const load = vi.fn();
        const subscribe = vi.fn();
        const onMessage = vi.fn((payload: { title: string; body: string }) => {
            void payload;
        });

        const started = startNotificationPolling(
            { id: 7 },
            load,
            subscribe,
            onMessage,
        );

        expect(started).toBe(true);
        expect(load).toHaveBeenCalledTimes(1);
        expect(subscribe).toHaveBeenCalledTimes(1);
        expect(subscribe).toHaveBeenCalledWith(onMessage);
    });
});
