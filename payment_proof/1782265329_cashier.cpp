#include <iostream>

using namespace std;

int main() 
{
    int qty_butter, qty_eggs, qty_flour;
    float price_butter, price_eggs, price_flour;
    
    
    cout << "Enter quantity of butter: ";
    cin >> qty_butter;
    cout << "Enter price per unit of butter: ";
    cin >> price_butter;
    
    
    cout << "Enter quantity of eggs: ";
    cin >> qty_eggs;
    cout << "Enter price per unit of eggs: ";
    cin >> price_eggs;
    
    
    cout << "Enter quantity of flour: ";
    cin >> qty_flour;
    cout << "Enter price per unit of flour: ";
    cin >> price_flour;
    
    
    float total_butter = qty_butter * price_butter;
    float total_eggs = qty_eggs * price_eggs;
    float total_flour = qty_flour * price_flour;
    
    
    float total_payment = total_butter + total_eggs + total_flour;
    
    
    cout << "\n Receipt \n";
    cout << "Butter: " << qty_butter << " x " << price_butter << " = " << total_butter << endl;
    cout << "Eggs: " << qty_eggs << " x " << price_eggs << " = " << total_eggs << endl;
    cout << "Flour: " << qty_flour << " x " << price_flour << " = " << total_flour << endl;
    cout << "Total Amount: " << total_payment << endl;

    return 0;
}

