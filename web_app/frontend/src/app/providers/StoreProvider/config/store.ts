import { configureStore } from "@reduxjs/toolkit";
import { counterReducer } from "entities/Counter";
import gameReducer from "entities/Game/model/slice/gameSlice"; 
import { StateSchema } from "./StateSchema";

export function createReduxStore(initialState?: StateSchema) {
    return configureStore<StateSchema>({
        reducer: {
            counter: counterReducer,
            game: gameReducer,
        },
        devTools: __IS_DEV__,
        preloadedState: initialState,
    });
}