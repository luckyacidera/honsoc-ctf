/*
HONSOC Misc Challenge: Fix Me
Goal: fix the beginner C mistakes, compile, and run.
The program should print the flag after the XOR loop works.
*/
#include <stdio.h>

int main() {
    unsigned char data[] = {109, 106, 107, 118, 106, 102, 94, 67, 76, 93, 122, 70, 122, 81, 74, 122, 85, 87, 76, 75, 81, 122, 67, 73, 68, 66, 88};
    int key = 0x25
    int n = sizeof(data) / sizeof(data[0]);

    for (int i = 0; i < n; i++ {
        data[i] = data[i] ^ key;
    }

    printf("%s\n", data);
    return 0;
}
