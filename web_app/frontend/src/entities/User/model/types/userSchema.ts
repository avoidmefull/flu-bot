export interface UserSchema {
    user: User;
}

export interface User {
    userBaseParametrs: UserBaseParametrs;
    userBalance: UserBalance;
    game: GameSchema;
    friends: Friends;
}

export interface UserBaseParametrs {
    token: string;
    username: string;
    avatar: string;
}

export interface UserBalance {
    balance: number;
    tickets: number;
    timestamp: number;
    farming?: Farming;
}

export interface Farming {
    startTime: number;
    endTime: number;
    earningsRate: number;
    earnings: number;
}

export interface GameSchema {
    status: boolean;
    id?: string;
    message?: string; 
}

export interface Friends {
    friendsArray: FriendsArray[];
    claimBalance: FriendsBalance;
}

export interface FriendsArray {
    username: string;
    totalFriends: number;
    balance: number;
    avatar: string;
}

export interface FriendsBalance {
    claimEarnings: number;
    referralToken: string;
    friendPercent: number;
    friendOfFriendPercent: number;
}