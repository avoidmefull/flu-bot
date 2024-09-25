import { createSlice, PayloadAction } from "@reduxjs/toolkit";
import {
    Farming,
    UserBalance,
    UserBaseParametrs,
    UserSchema,
    GameSchema,
    FriendsArray,
    FriendsBalance,
    Task,
    DailyReward,
} from "../types/userSchema";

const initialState: UserSchema = {
    user: {
        userBaseParametrs: {
            token: null,
            avatar: null,
            username: null,
        },
        userBalance: {
            balance: null,
            tickets: null,
            timestamp: null,
            farming: null,
        },
        game: {
            status: false,
            message: null,
            id: null,
        },
        friends: {
            friendsArray: [],
            claimBalance: {
                claimEarnings: null,
                friendPercent: null,
                friendOfFriendPercent: null,
            },
            referralToken: null,
            nextPage: null,
        },
        tasks: [
            {
                id: null,
                kind: null,
                type: null,
                icon: null,
                title: null,
                description: null,
                reward: null,
                hidden: null,
                status: null,
                socialSubscription: null,
                progressTarget: null,
            },
        ],
        dailyReward: {
            daysInRow: null,
            reward: {
                points: null,
                tickets: null,
            },
        },
    },
};

const userSlice = createSlice({
    name: "user",
    initialState: initialState,
    reducers: {
        setUserBaseParametrs: (
            state,
            action: PayloadAction<UserBaseParametrs>
        ) => {
            state.user.userBaseParametrs = action.payload;
        },
        setUserBalance: (state, action: PayloadAction<UserBalance>) => {
            state.user.userBalance = action.payload;
        },
        setFarming: (state, action: PayloadAction<Farming>) => {
            state.user.userBalance.farming = action.payload;
        },
        setGameParametrs: (state, action: PayloadAction<GameSchema>) => {
            state.user.game = action.payload;
        },
        setFriendsArray: (state, action: PayloadAction<FriendsArray[]>) => {
            state.user.friends.friendsArray = action.payload;
        },
        appendFriendsArray: (state, action: PayloadAction<FriendsArray[]>) => {
            state.user.friends.friendsArray = [
                ...state.user.friends.friendsArray,
                ...action.payload,
            ];
        },
        setFriendsBalance: (state, action: PayloadAction<FriendsBalance>) => {
            state.user.friends.claimBalance = action.payload;
        },
        setReferalToken: (state, action: PayloadAction<string>) => {
            state.user.friends.referralToken = action.payload;
        },
        setPageToken: (state, action: PayloadAction<string>) => {
            state.user.friends.nextPage = action.payload;
        },
        setUserTasks: (state, action: PayloadAction<Task[]>) => {
            state.user.tasks = action.payload;
        },
        updateTaskById: (state, action: PayloadAction<Task>) => {
            const updatedTask = action.payload;
            const taskIndex = state.user.tasks.findIndex(
                (task) => task.id === updatedTask.id
            );
            if (taskIndex !== -1) {
                state.user.tasks[taskIndex] = updatedTask;
            }
        },
        sortTasks: (state) => {
            state.user.tasks.sort((a, b) => {
                if (a.status === "FINISHED" && b.status !== "FINISHED") {
                    return 1;
                } else if (a.status !== "FINISHED" && b.status === "FINISHED") {
                    return -1;
                }
                return 0;
            });
        },
        setDailyReward: (state, action: PayloadAction<DailyReward>) => {
            state.user.dailyReward = action.payload;
        },
        setNullInDaysInRow: (state) => {
            state.user.dailyReward.daysInRow = null;
        },
    },
});

export const { actions: userActions } = userSlice;
export const { reducer: userReducer } = userSlice;
