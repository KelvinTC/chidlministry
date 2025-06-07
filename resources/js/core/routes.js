import { createRouter , createWebHashHistory } from "vue-router";

/************************************************************
 * Dashboard
 */

import dashboard from '../components/dashboard/index.vue';

let routes = [

    {
        path : '/',
        component: dashboard,
    },

];

/*************************************************************
 * Users
 *
 */

import UsersIndex from '../components/users/index.vue';
import UsersOpen from '../components/users/open.vue';
import UsersCreate from '../components/users/create.vue';
import UsersView from '../components/users/view.vue';
import UsersEdit from '../components/users/edit.vue';
import UsersDocuments from '../components/users/documents.vue';
import UsersGallery from '../components/users/gallery.vue';
import UsersTimeline from '../components/users/timeline.vue';
import UsersActivity from '../components/users/activity.vue';


routes = routes.concat([

    {
        path : '/users',
        component: UsersIndex,
    },

    {
        path: '/users/:id/create',
        component: UsersOpen,
        children: [

            {
                path: '/users/:id/create',
                component: UsersCreate
            },

            {
                path: '/users/:id/view',
                component: UsersView,
            },
            {
                path: '/users/:id/edit',
                component: UsersEdit,
            },
            {
                path: '/users/:id/documents',
                component: UsersDocuments,
            },
            {
                path: '/users/:id/gallery',
                component: UsersGallery,
            },
            {
                path: '/users/:id/timeline',
                component: UsersTimeline,
            },
            {
                path: '/users/:id/activity',
                component: UsersActivity,
            },
        ]
    },

]);


import ChildIndex from '../components/child/index.vue';
import ChildOpen from '../components/child/open.vue';
import ChildCreate from '../components/child/create.vue';
import ChildView from '../components/child/view.vue';
import ChildEdit from '../components/child/edit.vue';


routes = routes.concat([

    {
        path : '/child',
        component: ChildIndex,
    },

    {
        path: '/child/:id/create',
        component: ChildOpen,
        children: [

            {
                path: '/child/:id/create',
                component: ChildCreate
            },

            {
                path: '/child/:id/view',
                component: ChildView,
            },
            {
                path: '/child/:id/edit',
                component: ChildEdit,
            },

        ]
    },

]);

import AttendanceIndex from '../components/attendance/index.vue';
import AttendanceOpen from '../components/attendance/open.vue';
import AttendanceView from '../components/attendance/view.vue';

routes = routes.concat([

    {
        path : '/attendance',
        component: AttendanceIndex,
    },

    {
        path: '/attendance/:id/view',
        component: AttendanceOpen,
        children: [
            {
                path: '/attendance/:id/view',
                component: AttendanceView,
            },
        ]
    },

]);

/*************************************************************
 * Guardians - Add this section to your routes.js
 *
 */

import GuardianIndex from '../components/guardian/index.vue';
import GuardianOpen from '../components/guardian/open.vue';
import GuardianCreate from '../components/guardian/create.vue';
import GuardianView from '../components/guardian/view.vue';
import GuardianEdit from '../components/guardian/edit.vue';

routes = routes.concat([

    {
        path : '/guardian',
        component: GuardianIndex,
    },

    {
        path: '/guardian/:id/create',
        component: GuardianOpen,
        children: [

            {
                path: '/guardian/:id/create',
                component: GuardianCreate
            },

            {
                path: '/guardian/:id/view',
                component: GuardianView,
            },
            {
                path: '/guardian/:id/edit',
                component: GuardianEdit,
            },

        ]
    },

]);


/*************************************************************
 * System
 *
 */

import SystemIndex from '../components/system/index.vue';
import SystemOpen from '../components/system/open.vue';
import SystemCreate from '../components/system/create.vue';
import SystemView from '../components/system/view.vue';
import SystemEdit from '../components/system/edit.vue';
import SystemTimeline from '../components/system/timeline.vue';

routes = routes.concat([


    {
        path : '/system',
        component: SystemIndex,
    },

    {
        path: '/system/:id/create',
        component: SystemOpen,
        children: [

            {
                path: '/system/:id/create',
                component: SystemCreate
            },

            {
                path: '/system/:id/view',
                component: SystemView,
            },
            {
                path: '/system/:id/edit',
                component: SystemEdit,
            },
            {
                path: '/system/:id/timeline',
                component: SystemTimeline,
            },
        ]
    },

]);

/*************************************************************
 * Timeline
 *
 */

import TimelineIndex from '../components/timeline/index.vue';

routes = routes.concat([

    {
        path : '/timeline',
        component: TimelineIndex,
    },

]);

/*************************************************************
 * Profile
 *
 */

import Profile from "../components/profile/open.vue";
import ProfileView from "../components/profile/view.vue";
import ProfileEdit from "../components/profile/edit.vue";
import ProfilePassword from "../components/profile/password.vue";
import ProfileActivity from "../components/profile/activity.vue";



routes = routes.concat([

    {
        path : '/profile',
        component: Profile,
        children : [
            {
                path : '/profile',
                component : ProfileView
            },
            {
                path : '/profile/edit',
                component : ProfileEdit
            },
            {
                path : '/profile/password',
                component : ProfilePassword
            },
            {
                path : '/profile/activity',
                component : ProfileActivity
            },
        ]
    },

]);

/*************************************************************
 * Reports
 *
 */

import ReportsIndex from '../components/reports/index.vue';
import ReportsView from '../components/reports/view.vue';
import ReportsQueue from '../components/reports/queue.vue';

routes = routes.concat([

    {
        path : '/reports',
        component: ReportsIndex,
    },
    {
        path : '/reports/:id/view',
        component: ReportsView,
    },
    {
        path : '/queue',
        component: ReportsQueue,
    },

]);


const router = createRouter({
    history: createWebHashHistory(),
    routes: routes
});

export default router;
