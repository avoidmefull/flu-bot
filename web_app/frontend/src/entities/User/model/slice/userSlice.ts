import { createSlice, PayloadAction } from "@reduxjs/toolkit";
import {
    Farming,
    UserBalance,
    UserBaseParametrs,
    UserSchema,
    GameSchema,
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
    },
});

export const { actions: userActions } = userSlice;
export const { reducer: userReducer } = userSlice;
